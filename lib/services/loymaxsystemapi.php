<?php

namespace Saray\Loymax\Services;

use Saray\Loymax\Services\Abstract\AbstractLoymaxApi;
use Bitrix\Main\Config\Option;

class LoymaxSystemApi extends AbstractLoymaxApi
{
    public function __construct(
        protected string $baseUrl,
        protected string $basePath,
        protected string $user,
        protected string $password,
    )
    {
    }

    public static function getInstance(): ?static
    {
        $options = Option::getForModule('saray.loymax');
        $domain = $options["domain"] ?? null;

        return $domain ? new static(
            $domain,
            'systemapi/v1.2',
            $options["user"],
            $options["password"],
        ) : null;
    }

    public function setAccess(): void
    {
        if ($this->refreshToken) {
            $requestData = [
                'grant_type' => 'refresh_token',
                'refresh_token' => $this->refreshToken,
            ];
        } else {
            $requestData = [
                'grant_type' => 'password',
                'username' => $this->user,
                'password' => $this->password,
                'area' => 'users',
            ];
        }

        $purePath = '/authorizationService/token';
        $postFields = http_build_query($requestData);
        $headers = null;

        $response = $this->pureQuery(
            'POST',
            $purePath,
            $postFields,
            $headers,
        );

        if (is_array($response)) {
            $this->accessToken = $response['access_token'] ?? null;
            $this->refreshToken = $response['refresh_token'] ?? null;
        }
    }
}
