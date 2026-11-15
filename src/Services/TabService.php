<?php

namespace Seblhaire\MenuAndTabUtils\Services;

use Seblhaire\MenuAndTabUtils\Contracts\TabServiceContract;
use Seblhaire\MenuAndTabUtils\Classes\TabBuilder;

class TabService implements TabServiceContract {

    public function init($id, $data) {
        return new TabBuilder($id, $data);
    }
}
