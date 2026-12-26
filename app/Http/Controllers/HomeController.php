<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Send each role to its own page.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        return redirect()->route(match ($request->user()->role) {
            UserRole::Admin => 'admin.bookings',
            UserRole::PropertyOwner => 'owner.bookings.index',
            UserRole::User => 'bookings.index',
        });
    }
}
