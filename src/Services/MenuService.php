<?php

namespace Seblhaire\MenuAndTabUtils\Services;

use Seblhaire\MenuAndTabUtils\Classes\MenuBuilder;

class MenuService implements MenuServiceContract {

    public function init($id, $data) {
        return new MenuBuilder($id, $data);
    }
}
