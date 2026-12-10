<?php

declare(strict_types=1);

namespace App\Config;

use Lyrasoft\Agents\AgentsPackage;
use Windwalker\Core\Attributes\ConfigModule;

return #[ConfigModule(name: 'agents', enabled: true, priority: 100, belongsTo: AgentsPackage::class)]
static fn() => [
    'providers' => [
        AgentsPackage::class,
    ],
];
