<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CompteController extends Controller
{
    // Le middleware auth garantit que le compte affiché est celui de la session.
    public function compte(Request $request): View
    {
        return view('compte.compte', [
            'utilisateur' => $request->user(),
        ]);
    }
}
