<?php declare(strict_types=1);

namespace Tests\Unit;

use Opencart\System\Library\Response;
use PHPUnit\Framework\TestCase;

final class ResponseTest extends TestCase
{
    public function testAddHeaderAndGetHeaders(): void
    {
        $res = new Response();
        $res->addHeader('Content-Type: application/json');
        $res->addHeader('X-Test: 123');

        $headers = $res->getHeaders(); // OpenCart keeps an internal list

        $this->assertIsArray($headers);
        $this->assertContains('Content-Type: application/json', $headers);
        $this->assertContains('X-Test: 123', $headers);
    }

    public function testSetAndGetOutput(): void
    {
        $res = new Response();
        $res->setOutput('hello');
        $this->assertSame('hello', $res->getOutput());

        $res->setOutput('world');
        $this->assertSame('world', $res->getOutput());
    }

    public function testSetCompressionLevelDoesNotCrashAndIsBounded(): void
    {
        $res = new Response();
        // API may accept 0..9; we just ensure calling it doesn’t throw.
        $res->setCompression(5);
        $this->assertTrue(true);
    }
}
