#!/usr/bin/env php
<?php

declare(strict_types=1);

// Composer's proxy in vendor/bin names the autoloader of the project. Without it this is a checkout, or a file in vendor/voku/slop-scan/bin.
$candidates = [$GLOBALS['_composer_autoload_path'] ?? null, __DIR__ . '/../vendor/autoload.php', __DIR__ . '/../../../autoload.php'];
$autoload = null;
foreach ($candidates as $candidate) {
    if (is_string($candidate) && is_file($candidate)) {
        $autoload = $candidate;
        break;
    }
}
if ($autoload === null) {
    fwrite(STDERR, "Composer autoload file not found. Run composer install.\n");
    exit(1);
}

require $autoload;

exit((new \SlopScan\Console\SlopScanApplication())->run());
