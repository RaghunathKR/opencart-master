<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class DocumentTest extends TestCase
{
    private function makeDocument()
    {
        // OC variants: \Opencart\System\Library\Document
        if (class_exists('\Opencart\System\Library\Document')) {
            return new \Opencart\System\Library\Document();
        }
        $this->markTestSkipped('Document class not available.');
    }

    public function testTitleDescriptionKeywords(): void
    {
        $doc = $this->makeDocument();

        $doc->setTitle('Home');
        $doc->setDescription('Welcome page');
        $doc->setKeywords('shop,opencart');

        $this->assertSame('Home', $doc->getTitle());
        $this->assertSame('Welcome page', $doc->getDescription());
        $this->assertSame('shop,opencart', $doc->getKeywords());
    }

    public function testLinksStylesScriptsCollections(): void
    {
        $doc = $this->makeDocument();

        $doc->addLink('https://cdn.example/css/main.css', 'stylesheet');
        $doc->addStyle('catalog/view/theme/default/stylesheet.css');
        $doc->addScript('catalog/view/javascript/app.js', 'footer');

        $links  = $doc->getLinks();
        $styles = $doc->getStyles();
        $scripts= $doc->getScripts('footer');

        $this->assertIsArray($links);
        $this->assertIsArray($styles);
        $this->assertIsArray($scripts);

        $this->assertNotEmpty($links);
        $this->assertNotEmpty($styles);
        $this->assertNotEmpty($scripts);
    }
}
