<?php declare(strict_types=1);

namespace Tests\Unit;

use Opencart\System\Library\Url;
use PHPUnit\Framework\TestCase;

final class UrlTest extends TestCase
{
    public function testBuildsProductLinkForLocalhostExample(): void
{
    $url = new Url('http://localhost/opencartMaster/');

    $built = $url->link('product/product', [
        'language'   => 'en-gb',
        'product_id' => 43,
    ]);

    // HTML context must escape ampersands
    $this->assertSame(
        'http://localhost/opencartMaster/index.php?route=product/product&amp;language=en-gb&amp;product_id=43',
        $built
    );
}

    public function testLinkCanReturnJsSafeUrlWhenRequested(): void
    {
        $url = new Url('http://localhost/opencart/');

        $built = $url->link('checkout/cart', 'coupon=SAVE10', true);

        $this->assertSame(
            'http://localhost/opencart/index.php?route=checkout/cart&coupon=SAVE10',
            $built
        );
    }

    public function testLinkAppliesRewritesIfProvided(): void
    {
        $url = new Url('http://localhost/opencart/');

        $rewrite = new class {
            public function rewrite(string $u): string {
                return str_replace('index.php?route=product/product', 'products', $u);
            }
        };
        $url->addRewrite($rewrite);

        $built = $url->link('product/product', ['product_id' => 7]);

        $this->assertSame(
            'http://localhost/opencart/products&amp;product_id=7',
            $built
        );
    }
}
