<?php

declare(strict_types=1);

namespace App\Tests\Unit\Module\Admin;

use App\Module\Admin\Dashboard\DashboardController;
use App\Module\Admin\Dashboard\DashboardView;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Windwalker\Core\Application\AppContext;
use Windwalker\Core\Attributes\Test\AutoMigrate;
use Windwalker\Core\Testing\Traits\ControllerTestTrait;
use Windwalker\Core\Testing\Traits\DatabaseTestTrait;
use Windwalker\Core\View\View;
use Windwalker\DI\DIOptions;

#[CoversClass(DashboardController::class)]
#[CoversClass(DashboardView::class)]
class DashboardViewTest extends TestCase
{
    use ControllerTestTrait;
    use DatabaseTestTrait;

    #[Test]
    public function controllerPing(): void
    {
        $result = $this->dispatchController([DashboardController::class, 'ping']);

        $this->assertSame('pong', $result);
    }

    #[Test]
    public function prepareReturnsEmptyData(): void
    {
        $view = static::make(DashboardView::class, options: new DIOptions(ignoreAttributes: true));

        $data = $view->prepare($this->createStub(AppContext::class), $this->createStub(View::class));

        $this->assertSame([], $data);
    }

    // The admin layout reads the `sessions` table, so the schema is migrated first.
    #[Test]
    #[AutoMigrate]
    public function renderView(): void
    {
        $html = (string) static::make(DashboardView::class)->render()->getBody();

        $this->assertStringContainsString('Section title', $html);
        $this->assertStringContainsString('<table class="table table-striped">', $html);
        $this->assertStringContainsString('fal fa-users-gear', $html);
    }
}
