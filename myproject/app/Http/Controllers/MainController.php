<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function home() 
    {
        return view(view: 'home');
    }

    public function about() 
    {
        return view(view: 'about');
    }

    public function art() 
    {
        return view(view: 'art');
    }

    public function review() 
    {
        return view(view: 'review');
    }

    public function review_check(Request $request) 
    {
        $valid = $request->validate([
            'email' => 'required|min:4|max:100',
            'subject' => 'required|min:4|max:100',
            'message' => 'required|min:15|max:500'
        ]);
    }

}
