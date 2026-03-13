<?php

$localConfig = __DIR__ . '/app.local.php';

if (file_exists($localConfig)) {
    return require $localConfig;
}

return require __DIR__ . '/app.example.php';
