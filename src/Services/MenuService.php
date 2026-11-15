<?php

namespace Seblhaire\MenuAndTabUtils\Services;

use Seblhaire\MenuAndTabUtils\Classes\MenuBuilder;
use Seblhaire\MenuAndTabUtils\Contracts\MenuServiceContract;
class MenuService implements MenuServiceContract {

    public function init($id, $data) {
        return new MenuBuilder($id, $data);
    }
}
