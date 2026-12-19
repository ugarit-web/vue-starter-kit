<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Multi-Surface Web Routing Dispatcher
|--------------------------------------------------------------------------
| Coordinates independent application delivery surfaces:
| 1. apps/web   - Public website & landing page
| 2. apps/panel - Authenticated dashboard & user settings
| 3. apps/auth  - Authentication & WebAuthn discovery endpoints
*/

require base_path('apps/web/routes/web.php');
require base_path('apps/panel/routes/web.php');

if (file_exists(base_path('apps/auth/routes/web.php'))) {
    require base_path('apps/auth/routes/web.php');
}
