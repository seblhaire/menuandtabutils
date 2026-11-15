<?php

namespace Seblhaire\MenuAndTabUtils\Services;

use Seblhaire\MenuAndTabUtils\Classes\BreadcrumbBuilder;

use Seblhaire\MenuAndTabUtils\Contracts\MenuServiceContract;

class BreadcrumbService implements MenuServiceContract {

    public function init($id, $data) {
        return new BreadcrumbBuilder($id, $data);
    }
}
