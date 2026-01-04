<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index()
    {
        // Dapatkan complaints berdasarkan user_id atau resident_id jika ada
        $user = Auth::user();
        $resident = $user->resident;

        if ($resident) {
            $complaints = Complaint::where('resident_id', $resident->id)->paginate(5);
        } else {
            // Jika tidak ada resident, tampilkan halaman kosong
            $complaints = Complaint::where('resident_id', 0)->paginate(5);
        }

        return view('pages.complaint.index', compact('complaints'));
    }

    public function create()
    {
        return view('pages.complaint.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $resident = $user->resident;

        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'photo_proof' => 'nullable|image|file|max:2048'
        ]);

        // Jika user belum punya resident, buat satu dengan data minimal
        if (!$resident) {
            $resident = \App\Models\Resident::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'nik' => '',
                'phone' => '',
                'alamat' => '',
            ]);
        }

        $validatedData['resident_id'] = $resident->id;

        if ($request->file('photo_proof')) {
            $validatedData['photo_proof'] = $request->file('photo_proof')->store('complaint-images', 'public');
        }

        Complaint::create($validatedData);

        return redirect('/complaint')->with('success', 'Aduan berhasil dikirim!');
    }

    public function edit($id)
    {
        $user = Auth::user();
        $resident = $user->resident;
        $complaint = Complaint::findOrFail($id);

        // Ensure user owns the complaint
        if ($resident && $complaint->resident_id != $resident->id) {
            abort(403);
        }

        return view('pages.complaint.edit', compact('complaint'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $resident = $user->resident;
        $complaint = Complaint::findOrFail($id);

        if ($resident && $complaint->resident_id != $resident->id) {
            abort(403);
        }

        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'photo_proof' => 'nullable|image|file|max:2048'
        ]);

        if ($request->file('photo_proof')) {
            if ($complaint->photo_proof) {
                Storage::delete($complaint->photo_proof);
            }
            $validatedData['photo_proof'] = $request->file('photo_proof')->store('complaint-images', 'public');
        }

        $complaint->update($validatedData);

        return redirect('/complaint')->with('success', 'Aduan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $resident = $user->resident;
        $complaint = Complaint::findOrFail($id);

        if ($resident && $complaint->resident_id != $resident->id) {
            abort(403);
        }

        if ($complaint->photo_proof) {
            Storage::delete($complaint->photo_proof);
        }

        $complaint->delete();

        return redirect('/complaint')->with('success', 'Aduan berhasil dihapus!');
    }

    public function adminIndex()
    {
        // For Admin: Get all complaints
        $complaints = Complaint::with('resident.user')->latest()->paginate(10);
        return view('pages.admin.complaint.index', compact('complaints'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,processing,complated,rejected'
        ]);

        $complaint = Complaint::findOrFail($id);
        $complaint->status = $request->status;
        $complaint->save();

        return back()->with('success', 'Status aduan berhasil diperbarui!');
    }

    public function adminShow($id)
    {
        $complaint = Complaint::with('resident.user')->findOrFail($id);
        return view('pages.admin.complaint.show', compact('complaint'));
    }

    public function adminDestroy($id)
    {
        $complaint = Complaint::findOrFail($id);

        if ($complaint->photo_proof) {
            Storage::delete($complaint->photo_proof);
        }

        $complaint->delete();

        return redirect()->route('admin.complaint.index')->with('success', 'Aduan berhasil dihapus secara permanen.');
    }
}
