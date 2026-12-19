<?php

declare(strict_types=1);

use Apps\Auth\Providers\AuthAppServiceProvider;
use Apps\Panel\Providers\PanelAppServiceProvider;
use Apps\Web\Providers\WebAppServiceProvider;

return [
    WebAppServiceProvider::class,
    PanelAppServiceProvider::class,
    AuthAppServiceProvider::class,
];
