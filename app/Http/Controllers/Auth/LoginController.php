<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Tempat redirect setelah login berhasil.
     */
    protected $redirectTo = '/';

    /**
     * Hapus atau komentari constructor ini karena Laravel 11
     * tidak mendukung $this->middleware() di sini.
     */
    /*
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    */
}