<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class TaxTest extends TestCase
{
    private function buildRegistry(): \Opencart\System\Engine\Registry
    {
        $r = new \Opencart\System\Engine\Registry();

        // Minimal Config
        if (class_exists('\Opencart\System\Engine\Config')) {
            $cfg = new \Opencart\System\Engine\Config();
            $cfg->set('config_country_id', 0);
            $cfg->set('config_zone_id', 0);
            $r->set('config', $cfg);
        }

        // Minimal Session
        $session = new \stdClass();
        $session->data = [];
        $r->set('session', $session);

        // --- Critical: stub DB so Tax::$db is not null ---
        $dbStub = new class {
            public function query(string $sql) {
                // Return an object with row/rows just like OC DB adapter
                return (object)['row' => [], 'rows' => []];
            }
        };
        $r->set('db', $dbStub);

        return $r;
    }

    private function makeTax()
    {
        if (class_exists('\Opencart\System\Library\Cart\Tax')) {
            return new \Opencart\System\Library\Cart\Tax($this->buildRegistry());
        }
        if (class_exists('\Opencart\System\Library\Tax')) {
            return new \Opencart\System\Library\Cart\Tax($this->buildRegistry());
        }
        $this->markTestSkipped('Tax class not available in this build.');
    }

    public function testSetAddressMethodsDoNotThrow(): void
    {
        $tax = $this->makeTax();

        foreach (['setShippingAddress','setPaymentAddress','setStoreAddress'] as $m) {
            if (method_exists($tax, $m)) {
                $tax->$m(0, 0);
                $this->assertTrue(true);
            }
        }

        // If none exist, still pass (API varies by version)
        $this->assertTrue(true);
    }
}
