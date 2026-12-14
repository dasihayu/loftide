<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Render the admin overview dashboard or send CS agents to Live Support.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isCs()) {
            return redirect()->route('dashboard.support.index');
        }

        return view('dashboard');
    }
}
