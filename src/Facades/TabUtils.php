<?php

namespace Seblhaire\MenuAndTabUtils\Facades;

use Seblhaire\MenuAndTabUtils\Services\TabService;

use Illuminate\Support\Facades\Facade;

class TabUtils extends Facade {

    protected static function getFacadeAccessor() {
        return TabService::class;
    }
}
