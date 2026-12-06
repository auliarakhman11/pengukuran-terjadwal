<?php

namespace App\Providers;

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\ProviderInterface;
use Laravel\Socialite\Two\User;

class SsoProvider extends AbstractProvider implements ProviderInterface
{
    /**
     * The scopes being requested.
     *
     * @var array
     */
    protected $scopes = ['*'];

    /**
     * The separating character for the requested scopes.
     *
     * @var string
     */
    protected $scopeSeparator = ' ';

    /**
     * Get the base SSO server URL for browser redirects.
     *
     * @return string
     */
    protected function getBaseUrl(): string
    {
        return rtrim((string) config('services.sso.base_url', 'http://localhost:8000'), '/');
    }

    /**
     * Get the base SSO server URL for server-to-server HTTP requests.
     *
     * @return string
     */
    protected function getServerBaseUrl(): string
    {
        $internalUrl = config('services.sso.internal_url');

        if (!empty($internalUrl)) {
            return rtrim((string) $internalUrl, '/');
        }

        return $this->getBaseUrl();
    }

    /**
     * {@inheritdoc}
     */
    protected function getAuthUrl($state): string
    {
        return $this->buildAuthUrlFromBase($this->getBaseUrl() . '/oauth/authorize', $state);
    }

    /**
     * {@inheritdoc}
     */
    protected function getTokenUrl(): string
    {
        return $this->getServerBaseUrl() . '/oauth/token';
    }

    /**
     * {@inheritdoc}
     */
    protected function getUserByToken($token)
    {
        $response = $this->getHttpClient()->get($this->getServerBaseUrl() . '/api/user', [
            RequestOptions::HEADERS => [
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ],
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * Build a hardened Guzzle HTTP client for server-to-server SSO requests.
     *
     * @return \GuzzleHttp\Client
     */
    protected function getHttpClient()
    {
        if (!is_null($this->httpClient)) {
            return $this->httpClient;
        }

        $options = $this->guzzle;

        $verifySsl = config('services.sso.verify_ssl', true);
        if (is_string($verifySsl)) {
            $normalizedVerify = strtolower(trim($verifySsl));
            if (in_array($normalizedVerify, ['false', '0', 'no', 'off'], true)) {
                $verifySsl = false;
            } elseif (in_array($normalizedVerify, ['true', '1', 'yes', 'on', ''], true)) {
                $verifySsl = true;
            }
        } else {
            $verifySsl = (bool) $verifySsl;
        }

        $forceIpv4 = filter_var(config('services.sso.force_ipv4', true), FILTER_VALIDATE_BOOLEAN);
        $httpVersion = (string) config('services.sso.http_version', '1.1');
        $timeout = max(5, (int) config('services.sso.timeout', 30));
        $connectTimeout = max(3, (int) config('services.sso.connect_timeout', 15));

        $curlOptions = $options['curl'] ?? [];

        if ($forceIpv4) {
            $options[RequestOptions::FORCE_IP_RESOLVE] = 'v4';
            if (defined('CURLOPT_IPRESOLVE') && defined('CURL_IPRESOLVE_V4')) {
                $curlOptions[\CURLOPT_IPRESOLVE] = \CURL_IPRESOLVE_V4;
            }
        }

        if ($httpVersion === '1.1') {
            $options[RequestOptions::VERSION] = '1.1';
            if (defined('CURLOPT_HTTP_VERSION') && defined('CURL_HTTP_VERSION_1_1')) {
                $curlOptions[\CURLOPT_HTTP_VERSION] = \CURL_HTTP_VERSION_1_1;
            }
        }

        if (defined('CURLOPT_FRESH_CONNECT')) {
            $curlOptions[\CURLOPT_FRESH_CONNECT] = true;
        }
        if (defined('CURLOPT_FORBID_REUSE')) {
            $curlOptions[\CURLOPT_FORBID_REUSE] = true;
        }

        $resolveIp = trim((string) config('services.sso.resolve_ip', ''));
        if ($resolveIp !== '' && defined('CURLOPT_RESOLVE')) {
            $parsedServer = parse_url($this->getServerBaseUrl());
            $serverHost = $parsedServer['host'] ?? null;
            $serverScheme = strtolower($parsedServer['scheme'] ?? 'https');
            $serverPort = $parsedServer['port'] ?? ($serverScheme === 'http' ? 80 : 443);

            if ($serverHost && !filter_var($serverHost, FILTER_VALIDATE_IP)) {
                $curlOptions[\CURLOPT_RESOLVE] = ["{$serverHost}:{$serverPort}:{$resolveIp}"];
            }
        }

        $defaultHeaders = $options[RequestOptions::HEADERS] ?? [];
        if (!array_key_exists('User-Agent', $defaultHeaders) && !array_key_exists('user-agent', $defaultHeaders)) {
            $defaultHeaders['User-Agent'] = (string) config('services.sso.user_agent', 'BPN-Banjarbaru-SSO-Client/1.0');
        }

        $internalUrl = config('services.sso.internal_url');
        if (!empty($internalUrl)) {
            $publicHost = parse_url($this->getBaseUrl(), PHP_URL_HOST);
            $publicPort = parse_url($this->getBaseUrl(), PHP_URL_PORT);
            $serverHost = parse_url($this->getServerBaseUrl(), PHP_URL_HOST);

            if ($publicHost && $serverHost && strcasecmp($publicHost, $serverHost) !== 0 && !isset($defaultHeaders['Host'])) {
                $defaultHeaders['Host'] = $publicPort ? "{$publicHost}:{$publicPort}" : $publicHost;
            }
        }

        $options[RequestOptions::VERIFY] = $options[RequestOptions::VERIFY] ?? $verifySsl;
        $options[RequestOptions::TIMEOUT] = $options[RequestOptions::TIMEOUT] ?? $timeout;
        $options[RequestOptions::CONNECT_TIMEOUT] = $options[RequestOptions::CONNECT_TIMEOUT] ?? $connectTimeout;
        $options[RequestOptions::HEADERS] = $defaultHeaders;

        if (!empty($curlOptions)) {
            $options['curl'] = $curlOptions;
        }

        $this->httpClient = new Client($options);

        return $this->httpClient;
    }

    /**
     * {@inheritdoc}
     */
    protected function mapUserToObject(array $user)
    {
        return (new User)->setRaw($user)->map([
            'id' => $user['id'] ?? null,
            'nip' => $user['nip'] ?? null,
            'nickname' => $user['username'] ?? null,
            'name' => $user['name'] ?? null,
            'email' => $user['email'] ?? null,
            'avatar' => null,
        ]);
    }
}
