<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;

// يرث من Controller لارافيل عشان نقدر نستخدم $this->middleware() في كونترولرات laravel/ui
abstract class Controller extends BaseController
{
    //
}
