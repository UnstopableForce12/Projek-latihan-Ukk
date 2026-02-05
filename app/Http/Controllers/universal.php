<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class universal extends Controller
{
    public function login(Request $request) {
        auth::user();
    }
}
