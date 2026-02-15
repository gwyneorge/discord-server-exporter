<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class test
{
    public function __invoke()
    {
        abort(200,'nice!');
    }
}
