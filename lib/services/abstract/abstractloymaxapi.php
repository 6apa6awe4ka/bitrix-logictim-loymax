<?php

namespace Saray\Loymax\Services\Abstract;

abstract class AbstractLoymaxApi
{
    protected string $baseUrl;
    protected string $basePath;
    protected string $user;
    protected string $password;
    protected ?string $accessToken = null;
    protected ?string $refreshToken = null;

    public function query(
        string $method,
        string $path,
        ?array $data = null,
        ?array $additionalHeaders = null,
    )
    {
        if (!$this->accessToken) {
            $this->setAccess();
        }

        if (!$this->accessToken) {
            return null;
        }

        $purePath = $this->basePath . '/' . $path;

        $postFields = null;

        if ($data) {
            $postFields = json_encode($data);
        }

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->accessToken,
        ];

        if ($additionalHeaders) {
            $headers = array_merge($headers, $additionalHeaders);
        }

        $response = $this->pureQuery(
            $method,
            $purePath,
            $postFields,
            $headers,
        );

        return $response;
    }

    protected function pureQuery(
        string $method,
        string $purePath,
        ?string $postFields,
        ?array $headers,
    )
    {
        $ch = null;
        $response = null;

        $this->ch(
            $method,
            $purePath,
            $postFields,
            $headers,
            $ch,
            $response,
        );

        curl_close($ch);

        return is_string($response) ? json_decode($response, true) : null;
    }

    protected function ch(
        string $method,
        string $purePath,
        ?string $postFields,
        ?array $headers,
        &$ch,
        &$response,
    )
    {
        $url = $this->baseUrl . '/' . $purePath;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
        } elseif ($method === 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');  
        }

        if ($postFields) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FAILONERROR, true);

        if ($headers) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $response = curl_exec($ch);

        $errorMessage = null;

        if (curl_errno($ch)) {
            $errorMessage = curl_error($ch);
        }

        if ($errorMessage) {
            // $responseCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            #TODO:
        }

        return $ch;
    }

    abstract public function setAccess(): void;
}
