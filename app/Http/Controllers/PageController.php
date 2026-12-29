<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function currencies(): View
    {
        return view('pages.currencies');
    }

    public function transfer(): View
    {
        return view('pages.transfer');
    }

    public function legal(): View
    {
        return view('pages.legal');
    }
}
