<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class CartTest extends TestCase
{
    private function makeRegistry(): \Opencart\System\Engine\Registry
    {
        $r = new \Opencart\System\Engine\Registry();

        // Use the normalized Config class (aliased to Library\Config in bootstrap)
        $config = new \Opencart\System\Engine\Config();
        $config->set('config_currency', 'USD');
        $r->set('config', $config);

        // Minimal session
        if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
        $_SESSION['cart'] = [];
        $session = new \stdClass();
        $session->data = &$_SESSION;
        $r->set('session', $session);

        // Some Cart builds touch DB; give a harmless stub
        $dbStub = new class {
            public function query(string $sql) { return (object)['row'=>[], 'rows'=>[], 'num_rows'=>0]; }
            public function escape(string $v) { return $v; }
        };
        $r->set('db', $dbStub);

        return $r;
    }

    private function ensureCart(): void
    {
        if (!class_exists('\Opencart\System\Library\Cart\Cart')) {
            $this->markTestSkipped('Cart library not available in this build.');
        }
    }

    public function testAddThenRemoveLifecycle(): void
    {
        $this->ensureCart();

        $cart = new \Opencart\System\Library\Cart\Cart($this->makeRegistry());

        if (!method_exists($cart, 'add') || !method_exists($cart, 'remove')) {
            $this->markTestSkipped('Cart::add/remove API not available in this build.');
        }

        // Add product 43 twice (implementation may accumulate or overwrite)
        $cart->add(43, 2, []);
        $cart->add(43, 1, []);

        if (method_exists($cart, 'countProducts')) {
            $this->assertGreaterThanOrEqual(1, $cart->countProducts());
        } else {
            $this->assertNotEmpty($_SESSION['cart']);
        }

        $cart->remove(43);

        if (method_exists($cart, 'countProducts')) {
            $this->assertSame(0, $cart->countProducts());
        } else {
            $this->assertEmpty($_SESSION['cart']);
        }
    }
}
