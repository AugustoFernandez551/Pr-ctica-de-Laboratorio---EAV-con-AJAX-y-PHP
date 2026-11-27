<?php

spl_autoload_register(function (string $class): void {
    $file = "Libraries/Core/{$class}.php";
    if (file_exists($file)) {
        require_once $file;
    }
});
