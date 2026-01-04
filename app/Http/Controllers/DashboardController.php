<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Stats for Admin
        if ($user->role_id === 1) { // Assuming 1 is Admin
            $total = Complaint::count();
            $new = Complaint::where('status', 'new')->count();
            $processing = Complaint::where('status', 'processing')->count();
            $completed = Complaint::where('status', 'complated')->count(); // Note: typo 'complated' in DB enum
        } else {
            // Stats for Resident
            $residentId = $user->resident ? $user->resident->id : null;
            if ($residentId) {
                $total = Complaint::where('resident_id', $residentId)->count();
                $new = Complaint::where('resident_id', $residentId)->where('status', 'new')->count();
                $processing = Complaint::where('resident_id', $residentId)->where('status', 'processing')->count();
                $completed = Complaint::where('resident_id', $residentId)->where('status', 'complated')->count();
            } else {
                $total = $new = $processing = $completed = 0;
            }
        }

        return view('pages.dashboard', compact('total', 'new', 'processing', 'completed'));
    }
}
