<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Http\Requests\Keluhan\TanggapanKeluhanRequest;
use Illuminate\Http\Request;

class ComplaintAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $status = array_key_exists((string) $status, Complaint::STATUSES) ? $status : null;

        $list = Complaint::query()->when($status, fn ($q) => $q->where('status', $status))->latest()->paginate(8)->withQueryString();
        $selected = $request->query('id') ? Complaint::find($request->query('id')) : $list->first();

        return view('admin.complaints', [
            'list' => $list,
            'selected' => $selected,
            'status' => $status,
            'counts' => Complaint::query()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'total' => Complaint::count(),
        ]);
    }

    public function update(TanggapanKeluhanRequest $request, Complaint $complaint)
    {
        $data = $request->validated();
        if (! $complaint->canMoveTo($data['status'])) {
            return back()->with('error', 'Status keluhan tidak bisa dikembalikan ke '.Complaint::STATUSES[$data['status']].'.');
        }
        if (filled($data['reply'] ?? null)) {
            $data['replied_at'] = now();
        } else {
            unset($data['reply']);
        }
        $complaint->update($data);

        return back()->with('toast', 'Tanggapan terkirim ke pelapor '.$complaint->code());
    }
}
