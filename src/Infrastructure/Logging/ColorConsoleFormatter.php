<?php

namespace App\Infrastructure\Logging;

use Bramus\Monolog\Formatter\ColoredLineFormatter;

class ColorConsoleFormatter extends ColoredLineFormatter
{
    public function __construct()
    {
        parent::__construct();
    }
}