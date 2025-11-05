<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class RegistryTest extends TestCase
{
    private function makeRegistry(): \Opencart\System\Engine\Registry
    {
        if (!class_exists('\Opencart\System\Engine\Registry')) {
            $this->markTestSkipped('Registry class not available.');
        }
        return new \Opencart\System\Engine\Registry();
    }

    public function testSetGetHas(): void
    {
        $r = $this->makeRegistry();

        $this->assertFalse($r->has('foo'));

        $obj = new \stdClass();
        $obj->x = 1;

        $r->set('foo', $obj);

        $this->assertTrue($r->has('foo'));
        $this->assertSame($obj, $r->get('foo'));
    }

    public function testReferenceSemanticsOnObjects(): void
    {
        $r = $this->makeRegistry();

        $obj = new \stdClass();
        $obj->v = 10;

        $r->set('store', $obj);
        $pulled = $r->get('store');

        $pulled->v = 99;

        // same instance; mutation is visible
        $this->assertSame(99, $r->get('store')->v);
    }
}
