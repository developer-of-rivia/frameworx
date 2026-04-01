<?php

namespace Oloref\Frameworx\Request;

class Request
{
    public static function request($request)
    {
        if (array_key_exists('page', $request)) {
            return $request['page'];
        } else {
            echo 'Страница не доступна';
        }
    }
}