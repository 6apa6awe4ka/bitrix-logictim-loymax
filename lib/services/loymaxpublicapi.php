<?php

namespace Saray\Loymax\Services;

use Saray\Loymax\Services\Abstract\AbstractLoymaxApi;
use Bitrix\Main\Config\Option;
use Saray\Loymax\Services\LoymaxSystemApi\Users\CardsService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

class LoymaxPublicApi extends AbstractLoymaxApi
{
    protected ?string $xAccessToken = null;
    protected ?string $xRefreshToken = null;

    public function __construct(
        protected string $baseUrl,
        protected string $basePath,
        protected string $user,
        protected string $password,
        protected string $loymaxClientId,
        protected string $loymaxClientSecret,
        protected string $loymaxCallbackUrl,
        protected $loymaxPhone,
        protected UsersService $usersService,
        protected CardsService $userGetCardsService,
        protected ?string $cardNumber,
    )
    {
    }

    public static function getInstance(
        &$loymaxPublicApi,
        &$loymaxSystemApi,
        $loymaxPhone,
    ): void
    {
        if ($loymaxPhone) {
            $options = Option::getForModule('saray.loymax');
            $domain = $options["domain"] ?? null;

            if ($domain) {
                $loymaxSystemApi = new LoymaxSystemApi(
                    $domain,
                    'systemapi/v1.2',
                    $options["user"],
                    $options["password"],
                );

                $loymaxPublicApi = new static(
                    $domain,
                    'publicapi/v1.2',
                    $options["user"],
                    $options["password"],
                    $options['clientId'],
                    $options['clientSecret'],
                    $options['callbackUrl'],
                    $loymaxPhone,
                    new UsersService($loymaxSystemApi),
                    new CardsService($loymaxSystemApi),
                    null,
                );
            }
        }
    }

    public function setAccess(): void
    {
        if (!$this->cardNumber) {
            $userResponse = $this->usersService->query($this->loymaxPhone);
            $personId = $userResponse['data'][0]['id'] ?? null;

            if ($personId) {
                $cardsReponse = $this->userGetCardsService->query($personId);
                $this->cardNumber = $cardsReponse['data'][0]['number'] ?? null;
            }
        }

        if ($this->cardNumber) {
            $anonymousResponse = $this->pureQuery(
                'POST',
                '/authorizationService/token?client_id=' . $this->loymaxClientId,
                'grant_type=anonymous',
                [
                    'Content-Type: application/x-www-form-urlencoded',
                ],
            );

            $this->xAccessToken = $anonymousResponse['access_token'] ?? null;
            $this->xRefreshToken = $anonymousResponse['refresh_token'] ?? null;

            if ($this->xAccessToken) {
                $scope = ['account', 'history', 'profile', 'cards'];
                $xIdentifierPurePath = 'authorizationService/oauth/authorize?client_id=' . $this->loymaxClientId .
                    '&redirect_uri=' . urlencode($this->loymaxCallbackUrl) .
                    '&response_type=code&scope=' . implode('%20', $scope)
                ;

                $xIdentifierCh = null;
                $xIdentifierResponse = null;

                $this->ch(
                    'GET',
                    $xIdentifierPurePath,
                    null,
                    [
                        'Authorization: Bearer ' . $this->xAccessToken,
                        'X-Identifier: ' . $this->cardNumber,
                    ],
                    $xIdentifierCh,
                    $xIdentifierResponse,
                );

                $xIdentifierResponseCode = curl_getinfo($xIdentifierCh, CURLINFO_HTTP_CODE);
                $xIdentifierResponseRedirectUri = curl_getinfo($xIdentifierCh, CURLINFO_REDIRECT_URL);

                curl_close($xIdentifierCh);

                $authCode = null;

                if ($xIdentifierResponseCode === 302) {
                    if ($xIdentifierResponseRedirectUri) {
                        $authCodeMatches = null;
                        preg_match('/code=(\w+)/ui', $xIdentifierResponseRedirectUri, $authCodeMatches);
                    }
                    $authCode = $authCodeMatches[1] ?? null;
                }

                if ($authCode) {
                    $authPostFields = http_build_query([
                        'grant_type' => 'authorization_code',
                        'client_id' => $this->loymaxClientId,
                        'client_secret' => $this->loymaxClientSecret,
                        'redirect_uri' => $this->loymaxCallbackUrl,
                        'code' => $authCode,
                    ]);

                    $authResponse = $this->pureQuery(
                        'POST',
                        'authorizationservice/token',
                        $authPostFields,
                        [
                            'Authorization: Bearer ' . $this->xAccessToken,
                            'X-Identifier: ' . $this->cardNumber,
                        ],
                    );

                    $this->accessToken = $authResponse['access_token'] ?? null;
                    $this->refreshToken = $authResponse['refresh_token'] ?? null;
                }
            }
        }
    }
}
