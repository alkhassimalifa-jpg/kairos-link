<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Offer;
use App\Models\Application;
use App\Models\StudentProfile;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_students'      => User::where('role', 'student')->count(),
            'total_offers'        => Offer::where('statut', 'active')->count(),
            'total_applications'  => Application::count(),
            'accepted'            => Application::where('statut', 'acceptee')->count(),
        ];

        $recentOffers       = Offer::latest()->take(5)->get();
        $recentApplications = Application::with(['user', 'offer'])->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentOffers', 'recentApplications'));
    }

    public function students()
    {
        $students = User::where('role', 'student')
            ->with('profile')
            ->latest()
            ->paginate(12);

        return view('admin.students', compact('students'));
    }

    public function showStudent(User $student)
    {
        abort_if($student->isAdmin(), 404);
        $student->load(['profile', 'applications.offer']);
        return view('admin.student-detail', compact('student'));
    }

    public function applications()
    {
        $applications = Application::with(['user.profile', 'offer'])
            ->latest()
            ->paginate(15);

        return view('admin.applications', compact('applications'));
    }

    public function updateApplication(Request $request, Application $application)
    {
        $data = $request->validate([
            'statut'             => ['required', 'in:en_attente,vue,retenue,refusee,acceptee'],
            'commentaire_admin'  => ['nullable', 'string', 'max:500'],
        ]);

        $application->update($data);

        return back()->with('success', 'Candidature mise à jour avec succès.');
    }

    public function analytics()
    {
        $byFiliere    = StudentProfile::selectRaw('filiere, count(*) as count')->groupBy('filiere')->get();
        $byType       = Offer::selectRaw('type, count(*) as count')->groupBy('type')->get();
        $appsByStatut = Application::selectRaw('statut, count(*) as count')->groupBy('statut')->get();
        $topStudents  = StudentProfile::with('user')->orderByDesc('score')->take(5)->get();

        return view('admin.analytics', compact('byFiliere', 'byType', 'appsByStatut', 'topStudents'));
    }
}
