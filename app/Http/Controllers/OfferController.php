<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Offer;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::withCount('applications')->latest()->paginate(15);
        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        return view('admin.offers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateOffer($request);

        Offer::create(array_merge($data, [
            'competences_requises' => $this->parseSkills($data['competences_requises'] ?? ''),
            'created_by'           => Auth::id(),
        ]));

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offre publiée avec succès !');
    }

    public function show(Offer $offer)
    {
        $offer->load('applications.user.profile');
        return view('admin.offers.show', compact('offer'));
    }

    public function edit(Offer $offer)
    {
        return view('admin.offers.edit', compact('offer'));
    }

    public function update(Request $request, Offer $offer)
    {
        $data = $this->validateOffer($request);

        $offer->update(array_merge($data, [
            'competences_requises' => $this->parseSkills($data['competences_requises'] ?? ''),
        ]));

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offre mise à jour avec succès !');
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return redirect()->route('admin.offers.index')
            ->with('success', 'Offre supprimée.');
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    private function validateOffer(Request $request): array
    {
        return $request->validate([
            'titre'                => ['required', 'string', 'max:255'],
            'entreprise'           => ['required', 'string', 'max:255'],
            'type'                 => ['required', 'in:stage,emploi,alternance,freelance'],
            'localisation'         => ['required', 'string', 'max:255'],
            'description'          => ['required', 'string'],
            'competences_requises' => ['nullable', 'string'],
            'filiere_ciblee'       => ['nullable', 'string'],
            'niveau_cible'         => ['nullable', 'string'],
            'duree'                => ['nullable', 'string', 'max:100'],
            'remuneration'         => ['nullable', 'string', 'max:100'],
            'date_limite'          => ['nullable', 'date'],
            'statut'               => ['required', 'in:active,fermee,archivee'],
        ]);
    }

    private function parseSkills(string $raw): array
    {
        return array_values(
            array_filter(
                array_map('trim', explode(',', $raw))
            )
        );
    }
}
