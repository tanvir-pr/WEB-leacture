<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * From AUTHENTICATION chapter: admin page with role redirect.
 */
class AdminController extends Controller
{
    public function adminPage(Request $request): View|RedirectResponse
    {
        if ($request->user()?->role === 'admin') {
            return view('admin');
        }

        return redirect()->route('user');
    }
}
