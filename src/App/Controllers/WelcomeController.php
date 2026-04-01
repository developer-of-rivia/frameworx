<?php

namespace Oloref\Frameworx\App\Controllers;

use Oloref\Frameworx\View\View;

class WelcomeController
{
    CONST BIND_URL = 'Welcome';

    public static function index()
    {
        $data = [
            'meow' => 'mur',
            'say' => 'Hello World!'
        ];

        View::view('WelcomePage', $data);
    }
}