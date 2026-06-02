<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $q = $request->string('q')->trim();

        return $q === ''
            ? redirect()->route('flows.index')
            : redirect()->route('flows.index', ['q' => $q]);
    }
}
