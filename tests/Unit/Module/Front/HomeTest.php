<?php

declare(strict_types=1);

namespace App\Tests\Unit\Module\Front;

use App\Module\Front\Home\HomeController;
use App\Module\Front\Home\HomeView;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Windwalker\Core\Application\AppContext;
use Windwalker\Core\Attributes\Test\AutoMigrate;
use Windwalker\Core\Testing\Traits\DatabaseTestTrait;
use Windwalker\Core\View\View;
use Windwalker\DI\DIOptions;

#[CoversClass(HomeController::class)]
#[CoversClass(HomeView::class)]
class HomeTest extends TestCase
{
    use DatabaseTestTrait;

    #[Test]
    #[AutoMigrate]
    public function renderView(): void
    {
        $html = (string) static::make(HomeView::class)->render()->getBody();

        $this->assertStringContainsString('Hello, world!', $html);
    }

    #[Test]
    public function prepareReturnsEmptyData(): void
    {
        $view = static::make(HomeView::class, options: new DIOptions(ignoreAttributes: true));

        $data = $view->prepare($this->createStub(AppContext::class), $this->createStub(View::class));

        $this->assertSame([], $data);
    }
}
