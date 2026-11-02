<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
    	return view('backend.common.dashboard', [
    		'title'		=> 'Beranda',
    		'active'	=> 'dashboard'
    	]);
    }
}