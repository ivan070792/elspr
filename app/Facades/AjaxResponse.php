<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class AjaxResponse extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'ajax.response';
    }
}
