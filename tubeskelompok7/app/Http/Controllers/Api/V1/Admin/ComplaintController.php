<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Keluhan\TanggapanKeluhanRequest;
use App\Http\Resources\ComplaintResource;
use App\Models\Complaint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** FITUR 3: admin membaca dan menanggapi keluhan lewat REST API. */
class ComplaintController extends Controller
{
    /** Filter status (baru / diproses / selesai), kategori, dan kata kunci. */
    public function index(Request $request): AnonymousResourceCollection
    {
        return ComplaintResource::collection(
            Complaint::query()
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
                ->when($request->filled('category'), fn ($q) => $q->where('category', $request->input('category')))
                ->when($request->filled('q'), function ($q) use ($request) {
                    $keyword = $request->string('q')->toString();
                    $q->where(fn ($sub) => $sub->where('description', 'like', "%{$keyword}%")
                        ->orWhere('name', 'like', "%{$keyword}%")
                        ->orWhere('location', 'like', "%{$keyword}%"));
                })
                ->latest()
                ->paginate($request->integer('per_page', 15))
                ->withQueryString()
        );
    }

    public function show(Complaint $complaint): ComplaintResource
    {
        return new ComplaintResource($complaint);
    }

    /** Balas dan/atau ubah status. Status hanya boleh maju: baru → diproses → selesai (selain itu 409). */
    public function update(TanggapanKeluhanRequest $request, Complaint $complaint): JsonResponse
    {
        $data = $request->validated();
        if (! $complaint->canMoveTo($data['status'])) {
            return response()->json([
                'message' => 'Status keluhan tidak bisa dikembalikan dari '.Complaint::STATUSES[$complaint->status].' ke '.Complaint::STATUSES[$data['status']].'.',
            ], 409);
        }

        if (filled($data['reply'] ?? null)) {
            $data['replied_at'] = now();
        } else {
            unset($data['reply']);
        }
        $complaint->update($data);

        return response()->json(['message' => 'Tanggapan tersimpan untuk '.$complaint->code().'.', 'data' => new ComplaintResource($complaint)]);
    }
}
