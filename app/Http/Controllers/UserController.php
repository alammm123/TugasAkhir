<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function account_request_view()
    {
        $users = User::where('status', 'submitted')->get();
        $residents = Resident::where('user_id', null)->get();

        return view('pages.account-request.index', [
            'users' => $users,
            'residents' => $residents,
        ]);
    }

    public function account_approval(Request $request, $userId)
    {
        $request->validate([
            'for' => ['required', Rule::in(['approve', 'reject', 'active', 'deactived'])],
            'resident_id' => ['nullable', 'exists:residents,id']
        ]);

        $for = $request->input('for');

        $user = User::findOrFail($userId);
        $user->status = ($for == 'approve' || $for == 'active') ? 'approved' : 'rejected';
        $user->save();

        $residentId = $request->input('resident_id');
        
        if ($request->has('resident_id') && isset($residentId)) {
            Resident::where('id', $residentId)->update([
                'user_id' => $user->id,
            ]);
        }

        return back();
    }

    public function account_list_view()
    {
        $users = User::where('role_id', 2)->where('status', '!=', 'submitted')->get();

        return view('pages.account-list.index', [
            'users' => $users,
        ]);    
    }
}
