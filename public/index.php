<?php

declare(strict_types=1);

ini_set('default_charset', 'UTF-8');
header('Content-Type: text/html; charset=UTF-8');

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Core\App;

(new App())->run();
