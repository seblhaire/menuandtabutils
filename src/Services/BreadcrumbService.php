<?php

namespace Seblhaire\MenuAndTabUtils\Services;

use Seblhaire\MenuAndTabUtils\Classes\BreadcrumbBuilder;

use Seblhaire\MenuAndTabUtils\Contracts\BreadcrumbServiceContract;

class BreadcrumbService implements BreadcrumbServiceContract {

    public function init($id, $data) {
        return new BreadcrumbBuilder($id, $data);
    }
}
