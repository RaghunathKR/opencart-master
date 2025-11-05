<?php declare(strict_types=1);

namespace Tests\Unit;

use Opencart\System\Library\Language;
use PHPUnit\Framework\TestCase;

final class LanguageTest extends TestCase
{
    public function testGetReturnsKeyIfMissing(): void
    {
        $lang = new Language('en-gb');
        $this->assertSame('unknown_key', $lang->get('unknown_key'));
    }

    public function testSetThenGetReturnsValue(): void
    {
        $lang = new Language('en-gb');
        $lang->set('greeting', 'Hello');
        $this->assertSame('Hello', $lang->get('greeting'));
    }

    public function testAllAndClear(): void
    {
        $lang = new Language('en-gb');
        $lang->set('a', '1');
        $lang->set('b', '2');

        $this->assertSame(['a' => '1', 'b' => '2'], $lang->all());

        $lang->clear();
        $this->assertSame([], $lang->all());
    }
}
