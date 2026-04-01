<?php

namespace Oloref\Frameworx\Router;

use Oloref\Frameworx\App\Controllers\WelcomeController;

class Router
{
    public static function setControllers(): void
    {
        $files = glob(ROOT . 'Controllers/*.php');
        var_dump($files);
    }
    public static function route(string $url): void
    {
        $neededController = [WelcomeController::class, 'index'];
        $neededController();
    }
}