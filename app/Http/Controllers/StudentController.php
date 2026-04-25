<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Offer;
use App\Models\User;
use App\Models\Application;

class StudentController extends Controller
{
    public function dashboard()
    {
        /** @var User $user */
        $user    = Auth::user();
        $profile = $user->profile;

        // Recommended offers sorted by match score
        $recommendedOffers = collect();
        if ($profile) {
            $recommendedOffers = Offer::where('statut', 'active')
                ->get()
                ->map(function ($offer) use ($profile) {
                    $offer->match_score = $offer->matchScore($profile);
                    return $offer;
                })
                ->sortByDesc('match_score')
                ->take(3)
                ->values();
        }

        $recentApplications = $user->applications()
            ->with('offer')
            ->latest()
            ->take(3)
            ->get();

        return view('student.dashboard', compact('user', 'profile', 'recommendedOffers', 'recentApplications'));
    }

    public function profile()
    {
        /** @var User $user */
        $user    = Auth::user();
        $profile = $user->profile;
        return view('student.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'bio'         => ['nullable', 'string', 'max:1000'],
            'phone'       => ['nullable', 'string', 'max:30'],
            'linkedin'    => ['nullable', 'url', 'max:255'],
            'github'      => ['nullable', 'url', 'max:255'],
            'portfolio'   => ['nullable', 'url', 'max:255'],
            'filiere'     => ['nullable', 'string', 'max:100'],
            'niveau'      => ['nullable', 'string', 'max:50'],
            'competences' => ['nullable', 'string'],
        ]);

        $user->update(['name' => $data['name']]);

        $competences = array_values(
            array_filter(array_map('trim', explode(',', $data['competences'] ?? '')))
        );

        $user->profile->update([
            'bio'         => $data['bio'],
            'phone'       => $data['phone'],
            'linkedin'    => $data['linkedin'],
            'github'      => $data['github'],
            'portfolio'   => $data['portfolio'],
            'filiere'     => $data['filiere'],
            'niveau'      => $data['niveau'],
            'competences' => $competences,
            'score'       => $this->calculateScore($user->profile->fresh()),
        ]);

        // Recalculate with freshly updated values
        $freshProfile = $user->profile->fresh();
        $freshProfile->update(['score' => $this->calculateScore($freshProfile)]);

        return back()->with('success', 'Profil mis à jour avec succès !');
    }

    public function offers(Request $request)
    {
        /** @var User $user */
        $user    = Auth::user();
        $profile = $user->profile;

        $query = Offer::where('statut', 'active');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('titre', 'like', "%{$s}%")
                  ->orWhere('entreprise', 'like', "%{$s}%")
                  ->orWhere('localisation', 'like', "%{$s}%");
            });
        }

        $offers = $query->latest()->get();

        if ($profile) {
            $offers = $offers->map(function ($offer) use ($profile) {
                $offer->match_score = $offer->matchScore($profile);
                return $offer;
            })->sortByDesc('match_score')->values();
        }

        $appliedIds = $user->applications()->pluck('offer_id')->toArray();

        return view('student.offers', compact('offers', 'appliedIds'));
    }

    public function showOffer(Offer $offer)
    {
        abort_if($offer->statut !== 'active', 404);

        /** @var User $user */
        $user       = Auth::user();
        $hasApplied = $user->applications()->where('offer_id', $offer->id)->exists();
        $matchScore = $user->profile ? $offer->matchScore($user->profile) : 0;

        return view('student.offer-detail', compact('offer', 'hasApplied', 'matchScore'));
    }

    // ─── Private helpers ───────────────────────────────────────────────────────

    private function calculateScore($profile): int
    {
        $score = 0;
        if (! empty($profile->bio))        $score += 10;
        if (! empty($profile->phone))      $score += 5;
        if (! empty($profile->linkedin))   $score += 15;
        if (! empty($profile->github))     $score += 15;
        if (! empty($profile->portfolio))  $score += 10;
        $score += min(30, count($profile->competences ?? []) * 3);
        $score += min(15, count($profile->projets ?? []) * 5);
        return min(100, $score);
    }
}
