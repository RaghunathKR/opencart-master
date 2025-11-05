<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    private function makeConfig(): \Opencart\System\Engine\Config
    {
        if (!class_exists('\Opencart\System\Library\Config')) {
            $this->markTestSkipped('Config class not available.');
        }
        return new \Opencart\System\Engine\Config();
    }

    public function testSetGetHasAndDefault(): void
    {
        $cfg = $this->makeConfig();

        $this->assertFalse($cfg->has('foo'));

        $default = $cfg->get('foo');
        // Some OC builds return '' for missing keys, others return null
        $this->assertTrue($default === '' || $default === null, 'Missing key should be "" or null');

        $cfg->set('foo', 123);
        $this->assertTrue($cfg->has('foo'));
        $this->assertSame(123, $cfg->get('foo'));

        // overwrite preserves the new value
        $cfg->set('foo', 'bar');
        $this->assertSame('bar', $cfg->get('foo'));
    }

    public function testStoresDifferentTypes(): void
    {
        $cfg = $this->makeConfig();

        $cfg->set('int', 42);
        $cfg->set('str', 'hello');
        $cfg->set('arr', ['a' => 1]);
        $cfg->set('bool', false);

        $this->assertSame(42, $cfg->get('int'));
        $this->assertSame('hello', $cfg->get('str'));
        $this->assertSame(['a' => 1], $cfg->get('arr'));
        $this->assertFalse($cfg->get('bool'));
    }
}
