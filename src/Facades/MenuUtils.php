<?php

namespace Seblhaire\MenuAndTabUtils\Facades;

use Illuminate\Support\Facades\Facade;

use Seblhaire\MenuAndTabUtils\Services\MenuService;

class MenuUtils extends Facade {

    protected static function getFacadeAccessor() {
        return MenuService::class;
    }
}
