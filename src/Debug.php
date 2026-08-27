<?php

declare(strict_types=1);

namespace Yussuf\Core;

class Debug
{
    private function __construct() {}

    public static function dd(mixed $data): void
    {
        echo "<pre>";
        var_dump($data);
        echo "</pre>";
        die;
    }
}
