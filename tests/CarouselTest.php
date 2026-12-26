<?php

use Kirby\Cms\App;
use Kirby\Cms\Block;
use PHPUnit\Framework\TestCase;

final class CarouselTest extends TestCase
{
  protected function setUp(): void
  {
    App::$enableWhoops = false;
    // App::destroy() also clears the registered plugins
    require __DIR__ . '/../index.php';
    new App(['roots' => ['index' => '/dev/null']]);
  }

  protected function tearDown(): void
  {
    App::destroy();
  }

  private function openingTag(string $html): DOMElement
  {
    $this->assertStringStartsWith('<div class="carousel" ', $html);
    $document = new DOMDocument();
    $document->loadHTML($html, LIBXML_NOERROR);
    return $document->getElementsByTagName('div')->item(0);
  }

  public function testBlockOptionsAreRendered(): void
  {
    $block = new Block([
      'type' => 'carousel',
      'content' => [
        'images' => [],
        'autoplay' => true,
        'interval' => 3000,
        'ratio' => '3/2',
        'crop' => true,
      ],
    ]);
    $carousel = $this->openingTag($block->toHtml());

    $this->assertSame('true', $carousel->getAttribute('data-autoplay'));
    $this->assertSame('3000', $carousel->getAttribute('data-interval'));
    $this->assertSame('3/2', $carousel->getAttribute('data-ratio'));
    $this->assertSame('true', $carousel->getAttribute('data-crop'));
  }

  public function testSnippetDoesNotAutoplayByDefault(): void
  {
    $carousel = $this->openingTag(snippet('carousel', [
      'images' => [],
      'ratio' => 'auto',
      'crop' => false,
    ], true));

    $this->assertSame('false', $carousel->getAttribute('data-autoplay'));
    $this->assertSame('5000', $carousel->getAttribute('data-interval'));
    $this->assertSame('auto', $carousel->getAttribute('data-ratio'));
    $this->assertSame('false', $carousel->getAttribute('data-crop'));
  }
}
