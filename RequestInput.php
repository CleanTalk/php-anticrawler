<?php
declare(strict_types=1);

namespace Cleantalk\PHPAntiCrawler;

final class RequestInput
{
    private array $server;
    private array $cookies;
    private array $parameters;

    public function __construct(array $server, array $cookies, array $parameters)
    {
        $this->server = $server;
        $this->cookies = $cookies;
        $this->parameters = $parameters;
    }

    public static function fromGlobals(): self
    {
        return new self($_SERVER, $_COOKIE, $_REQUEST);
    }

    public function ip(): string
    {
        return $this->isTestIp() ? '10.10.10.10' : ($this->server['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public function userAgent(): string
    {
        return substr((string) ($this->server['HTTP_USER_AGENT'] ?? ''), 0, 1024);
    }

    public function url(): string
    {
        $scheme = (
            ($this->server['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
            || (!empty($this->server['HTTPS']) && $this->server['HTTPS'] !== 'off')
        ) ? 'https' : 'http';

        $host = $this->server['HTTP_X_FORWARDED_HOST'] ?? $this->server['HTTP_HOST'] ?? '';
        $uri = $this->server['REQUEST_URI'] ?? '';

        return "{$scheme}://{$host}{$uri}";
    }

    public function acceptLanguage(): string
    {
        return $this->server['HTTP_ACCEPT_LANGUAGE'] ?? '';
    }

    public function acceptEncoding(): string
    {
        return $this->server['HTTP_ACCEPT_ENCODING'] ?? '';
    }

    public function cookiePassed(): bool
    {
        return isset($this->cookies[CleanTalkAntiCrawler::COOKIE]) && $this->cookies[CleanTalkAntiCrawler::COOKIE] == 1;
    }

    public function isTestIp(): bool
    {
        return ($this->parameters['sfw_test_ip'] ?? '') === '10.10.10.10';
    }
}
