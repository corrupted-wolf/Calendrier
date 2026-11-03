<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use Illuminate\Contracts\View\View;

class EvenementController extends Controller
{
    public function index(): View
    {
        $evenements = Evenement::query()
            ->orderByDesc('dateDebut')
            ->orderByDesc('idEvenement')
            ->get();

        return view('evenements.index', compact('evenements'));
    }

    public function show(int $id): View
    {
        $evenement = Evenement::with('participants.utilisateur')->findOrFail($id);

        return view('evenements.show', compact('evenement'));
    }
}
