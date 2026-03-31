<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    public function about()
    {
        return view('pages/about');
    }


    public function accessDenied()
    {
        return view('errors/access_denied');
    }
}
