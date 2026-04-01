<?php
require __DIR__ . '/vendor/autoload.php';
use Oloref\Frameworx\Request\Request;
use Oloref\Frameworx\Router\Router;

// config
CONST ROOT = __DIR__;

//
$url = Request::request($_GET);

Router::setControllers();
Router::route($url);