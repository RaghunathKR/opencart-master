<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class CurrencyTest extends TestCase
{
    private function makeRegistry(): \Opencart\System\Engine\Registry
    {
        $r = new \Opencart\System\Engine\Registry();

        $config = new \Opencart\System\Engine\Config();
        // Default store currency + fake rates many builds read from config
        $config->set('config_currency', 'USD');

        // Provide example "values" so convert/format logic has something
        // Adjust keys if your build expects a different shape.
        $config->set('currency_USD', ['code'=>'USD', 'value'=>1.00]);
        $config->set('currency_EUR', ['code'=>'EUR', 'value'=>1.10]);

        $r->set('config', $config);

        // Minimal session
        $session = new \stdClass();
        $session->data = [];
        $r->set('session', $session);

        // --- Critical: Currency expects $registry->get('db')
        $dbStub = new class {
            public function query(string $sql) { return (object)['row'=>[], 'rows'=>[], 'num_rows'=>0]; }
            public function escape(string $v) { return $v; }
        };
        $r->set('db', $dbStub);

        return $r;
    }

    private function ensureCurrency(): void
    {
        if (!class_exists('\Opencart\System\Library\Cart\Currency')) {
            $this->markTestSkipped('Currency library not available in this build.');
        }
    }

    public function testConvertSameCurrencyIsIdentity(): void
    {
        $this->ensureCurrency();

        $currency = new \Opencart\System\Library\Cart\Currency($this->makeRegistry());

        $this->assertSame(100.0, $currency->convert(100.0, 'USD', 'USD'));
        $this->assertSame(0.0,   $currency->convert(0.0,   'EUR', 'EUR'));
    }

    public function testFormatReturnsStringWithDigits(): void
    {
        $this->ensureCurrency();

        $currency = new \Opencart\System\Library\Cart\Currency($this->makeRegistry());

        $out = $currency->format(1234.5, 'USD');
        $this->assertIsString($out);
        $this->assertMatchesRegularExpression('/\d/', $out);
    }
}
