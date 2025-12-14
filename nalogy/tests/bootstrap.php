<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

try {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
} catch (Throwable $e) {
    // ignore when Dotenv not available or bootEnv missing
}

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}
