<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    private $sharedPhonebillApi;
    public function __construct(SharedPhonebillApi $sharedPhonebillApi){
        $this->middleware('auth');
        $this->sharedPhonebillApi =$sharedPhonebillApi;

    }
    public function index()
    {
        return view('home');
    }
}
