<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'language' => 'required|string|in:ar,en'
        ]);

        session(['locale' => $request->language]);
        
        // Set the application locale
        app()->setLocale($request->language);
        
        return redirect()->back();
    }
}
