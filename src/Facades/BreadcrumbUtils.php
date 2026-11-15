<?php

namespace Seblhaire\MenuAndTabUtils\Facades;

use Illuminate\Support\Facades\Facade;
use Sebllhaire\MenuAndTabUtils\Services\BreadcrumbService;

class BreadcrumbUtils extends Facade {

    protected static function getFacadeAccessor() {
        return BreadcrumbService::class;
    }
}
