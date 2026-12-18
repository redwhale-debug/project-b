<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MemberController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', only: ['index']),
        ];
    }

    /**
     * Show the member dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        return view('member', ['user' => $user]);
    }
}
{
    //
}
