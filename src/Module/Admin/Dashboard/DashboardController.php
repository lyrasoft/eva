<?php

declare(strict_types=1);

namespace App\Module\Admin\Dashboard;

use Windwalker\Core\Attributes\Controller;

/**
 * The DashboardController class.
 */
#[Controller]
class DashboardController
{
    public function ping(): string
    {
        return 'pong';
    }
}
