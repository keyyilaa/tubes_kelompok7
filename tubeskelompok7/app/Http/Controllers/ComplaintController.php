<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Http\Requests\Keluhan\KeluhanRequest;
use Illuminate\Http\Request;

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

    public function store(KeluhanRequest $request)
    {
        $complaint = Complaint::create($request->complaintData());
        $request->session()->push('my_complaints', $complaint->id);

        return redirect()->route('complaints.create')->with('complaint_sent', $complaint->code());
    }
}
