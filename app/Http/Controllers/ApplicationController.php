<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Offer;
use App\Models\Application;

class ApplicationController extends Controller
{
    public function apply(Request $request, Offer $offer)
    {
        abort_if($offer->statut !== 'active', 404);

        $user = Auth::user();

        if ($user->applications()->where('offer_id', $offer->id)->exists()) {
            return back()->with('error', 'Vous avez déjà postulé à cette offre.');
        }

        $data = $request->validate([
            'lettre_motivation' => ['nullable', 'string', 'max:2000'],
        ]);

        Application::create([
            'user_id'           => $user->id,
            'offer_id'          => $offer->id,
            'lettre_motivation' => $data['lettre_motivation'] ?? null,
            'statut'            => 'en_attente',
        ]);

        return back()->with('success', 'Candidature envoyée avec succès ! 🎉');
    }

    public function myApplications()
    {
        $applications = Auth::user()
            ->applications()
            ->with('offer')
            ->latest()
            ->paginate(10);

        return view('student.applications', compact('applications'));
    }
}
