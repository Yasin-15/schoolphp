<?php

namespace App\Http\Controllers\Web\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_schools' => School::count(),
            'active_schools' => School::active()->count(),
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_users' => User::count(),
        ];

        $recent_schools = School::latest()->take(5)->get();
        
        $subscription_overview = [
            'active' => School::where('subscription_status', 'active')->count(),
            'expired' => School::where('subscription_status', 'expired')->count(),
            'trial' => School::where('subscription_status', 'trial')->count(),
            'inactive' => School::where('subscription_status', 'inactive')->count(),
        ];

        $expiring_soon = School::where('subscription_end', '>', now())
            ->where('subscription_end', '<=', now()->addDays(30))
            ->orderBy('subscription_end')
            ->get();

        return view('super-admin.dashboard', compact('stats', 'recent_schools', 'subscription_overview', 'expiring_soon'));
    }
}
