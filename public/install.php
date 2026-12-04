<?php

declare(strict_types=1);

require dirname(__DIR__) . '/config/config.php';
require dirname(__DIR__) . '/inc/core/core.php';

use App\Core\{AppException, ErrorHandler};

new ErrorHandler();

try {
    require INSTALL_FILE;
} catch (AppException $e) {
    $title = 'Exception';
    $message = $e->getMessage();

    require INFO_FILE;
}
