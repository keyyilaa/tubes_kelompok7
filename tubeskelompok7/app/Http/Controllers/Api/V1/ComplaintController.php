<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\KeluhanApiRequest;
use App\Http\Resources\ComplaintResource;
use App\Models\Complaint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** FITUR 3: pengunjung mengirim dan memantau keluhannya lewat REST API. */
class ComplaintController extends Controller
{
    /** Publik: pilihan kategori dan arti status. */
    public function options(): JsonResponse
    {
        return response()->json(['data' => [
            'categories' => Complaint::CATEGORIES,
            'statuses' => Complaint::STATUSES,
        ]]);
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return ComplaintResource::collection(
            Complaint::query()->where('user_id', $request->user()->id)->latest()
                ->paginate($request->integer('per_page', 10))->withQueryString()
        );
    }

    /** Kirim keluhan. Untuk melampirkan foto, kirim sebagai multipart/form-data dengan field "photo". */
    public function store(KeluhanApiRequest $request): JsonResponse
    {
        $complaint = new Complaint($request->complaintData());
        $complaint->forceFill(['user_id' => $request->user()->id])->save();

        return (new ComplaintResource($complaint->refresh()))
            ->additional(['message' => 'Keluhan terkirim dengan kode '.$complaint->code().'.'])
            ->response()
            ->setStatusCode(201);
    }

    /** Keluhan milik orang lain dijawab 404. */
    public function show(Request $request, Complaint $complaint): ComplaintResource
    {
        abort_unless($complaint->user_id === $request->user()->id, 404);

        return new ComplaintResource($complaint);
    }
}
