<?php

namespace Oloref\Frameworx\View;

class View
{
    public static function view(string $viewName, array $data = [])
    {
        include ROOT . "/src/App/Templates/$viewName.php";
    }
}