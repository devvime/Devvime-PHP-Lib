<?php

namespace Devvime\PHPLib;

class Redirect
{
    public static function route(string $path)
    {
        header("Location: {$path}");
    }
}