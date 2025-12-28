<?php

namespace core;

class App
{
    public function run()
    {
        echo "Mini Framework is running<br>";

        $controller = new \controllers\HomeController();
        $controller->index();
    }
}
