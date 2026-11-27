<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $user = auth()->user();

        return 'ยินดีต้อนรับ ' . esc($user->username)
            . ' | <a href="' . url_to('logout') . '">ออกจากระบบ</a>';
    }
}