<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LandingController extends Controller
{
    public function index()
    {
        $services  = __('landing.services.items');
        $portfolio = __('landing.portfolio.items');

        return view('landing.index', compact('services', 'portfolio'));
    }

    public function setLocale(string $locale)
    {
        if (in_array($locale, ['en', 'es'])) {
            session(['locale' => $locale]);
        }

        return redirect()->route('home');
    }

    public function contact(Request $request)
    {
        $request->validate([
            'name'    => 'required|min:2|max:100',
            'email'   => 'required|email|max:150',
            'service' => 'required|in:web-basic,web-pro,automation,other',
            'message' => 'required|min:10|max:2000',
        ]);

        // TODO: Mail::to('hello@weblab.mx')->send(new ContactMail($request->validated()));

        $thanks = app()->getLocale() === 'es'
            ? "¡Gracias {$request->name}! Te responderemos en menos de 24 horas."
            : "Thanks {$request->name}! We'll get back to you within 24 hours.";

        return redirect(route('home') . '#contact')->with('success', $thanks);
    }
}
