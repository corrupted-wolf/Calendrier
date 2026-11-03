<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CompteController extends Controller
{
    public function compte(Request $request): View
    {
        return view('compte.compte', [
            'utilisateur' => $request->user(),
        ]);
    }
}
