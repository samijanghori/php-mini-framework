<?php
spl_autoload_register(function ($class) {
    $class = str_replace("\\", "/", $class);
    $path = __DIR__ . "/" . $class . ".php";

    if (file_exists($path)) {
        require $path;
    } else {
        die("Class file not found: " . $path);
    }
});

$app = new core\App();
$app->run();
