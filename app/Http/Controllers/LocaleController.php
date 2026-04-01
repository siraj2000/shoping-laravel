<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        $supported = array_keys(config('app.available_locales', ['en' => 'English']));

        abort_unless(in_array($locale, $supported, true), 400);

        session(['locale' => $locale]);

        return redirect()->back();
    }
}
