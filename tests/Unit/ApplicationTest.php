<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Console\Application as ConsoleApp;
use App\Web\Application as WebApp;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Windwalker\Core\Application\WebApplication;
use Windwalker\Core\Console\ConsoleApplication;

class ApplicationTest extends TestCase
{
    #[Test]
    public function webApplicationExtendsCore(): void
    {
        $this->assertTrue(is_subclass_of(WebApp::class, WebApplication::class));
    }

    #[Test]
    public function consoleApplicationExtendsCore(): void
    {
        $this->assertTrue(is_subclass_of(ConsoleApp::class, ConsoleApplication::class));
    }
}
