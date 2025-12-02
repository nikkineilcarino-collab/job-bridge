<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SettingsPageController extends Controller
{
    public function profile(): View
    {
        return view('settings.profile');
    }

    public function password(): View
    {
        return view('settings.password');
    }
}
