<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
    public function create(Request $request)
    {
        // Keluhan milik pengunjung ini disimpan di sesi browser-nya.
        $ids = $request->session()->get('my_complaints', []);

        return view('complaints.create', [
            'mine' => Complaint::query()->whereIn('id', $ids)->latest()->take(5)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(Complaint::CATEGORIES)],
            'name' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ], [], ['category' => 'kategori', 'name' => 'nama', 'location' => 'lokasi', 'description' => 'deskripsi keluhan', 'photo' => 'foto']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('complaints', 'public');
        }
        unset($data['photo']);

        $complaint = Complaint::create($data);
        $request->session()->push('my_complaints', $complaint->id);

        return redirect()->route('complaints.create')->with('complaint_sent', $complaint->code());
    }
}
