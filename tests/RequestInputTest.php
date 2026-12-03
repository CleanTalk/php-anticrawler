<?php
declare(strict_types=1);

namespace Cleantalk\PHPAntiCrawler\Tests;

use ArrayObject;
use Cleantalk\PHPAntiCrawler\CleanTalkAntiCrawler;
use Cleantalk\PHPAntiCrawler\RequestInput;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class RequestInputTest extends TestCase
{
    public function testExplicitInputWorksWithSuperglobalsDisabled(): void
    {
        $server = [
            'REMOTE_ADDR' => '192.0.2.10',
            'HTTP_USER_AGENT' => 'Test browser',
            'HTTP_HOST' => 'example.test',
            'REQUEST_URI' => '/forum',
            'HTTP_ACCEPT_LANGUAGE' => 'en',
            'HTTP_ACCEPT_ENCODING' => 'gzip',
        ];
        $crawler = new CleanTalkAntiCrawler(['db_path' => ':memory:', 'api_key' => '']);
        $originalGlobals = [$_SERVER, $_COOKIE, $_REQUEST];
        $disabled = new class extends ArrayObject {
            public function offsetExists($key): bool
            {
                throw new RuntimeException('Illegal use of a superglobal');
            }
        };
        try {
            [$_SERVER, $_COOKIE, $_REQUEST] = [$server, [], []];
            self::assertFalse($crawler->badVisitor());

            [$_SERVER, $_COOKIE, $_REQUEST] = [$disabled, $disabled, $disabled];
            self::assertTrue($crawler->badVisitor(new RequestInput($server, [], [])));
            $cookies = [CleanTalkAntiCrawler::COOKIE => '1'];
            self::assertFalse($crawler->badVisitor(new RequestInput($server, $cookies, [])));
        } finally {
            [$_SERVER, $_COOKIE, $_REQUEST] = $originalGlobals;
        }
    }
}
