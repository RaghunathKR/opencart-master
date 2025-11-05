<?php declare(strict_types=1);

namespace Tests\Unit;

use Opencart\System\Library\Request;
use PHPUnit\Framework\TestCase;

final class RequestTest extends TestCase
{
    protected function setUp(): void
    {
        $_GET    = ['id' => '42', 'q' => 'abc def'];
        $_POST   = ['count' => '7', 'flag' => '1', 'zero' => '0'];
        $_COOKIE = ['token' => 'xyz'];
        $_FILES  = [];
        $_SERVER = ['HTTP_HOST' => 'example.test'];
    }

    public function testGetWithTypeCasting(): void
    {
        $req = new Request();
        $this->assertSame(42, $req->get('id', 'int'));
        $this->assertSame('abc def', $req->get('q', 'string'));
        $this->assertSame(0, $req->get('missing', 'int')); // null→0 when cast to int
    }

    public function testPostWithTypeCasting(): void
    {
        $req = new Request();
        $this->assertSame(7, $req->post('count', 'int'));
        $this->assertTrue($req->post('flag', 'bool'));
        $this->assertFalse($req->post('missing_flag', 'bool'));
        $this->assertSame(0, $req->post('zero', 'int'));
    }
}
