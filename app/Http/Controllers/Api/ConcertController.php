<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreConcertRequest;
use App\Http\Requests\UpdateConcertRequest;
use App\Http\Resources\ConcertResource;
use App\Models\Concert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ConcertController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $concerts = Concert::with('ticketCategories')
            ->when($request->filled('title'), function ($query) use ($request) {
                $query->where('title', 'ILIKE', '%'.$request->string('title').'%');
            })
            ->orderBy('event_date')
            ->paginate(10);

        return ConcertResource::collection($concerts);
    }

    public function show(int $id): ConcertResource
    {
        $concert = Concert::with('ticketCategories')->findOrFail($id);

        return new ConcertResource($concert);
    }

    public function store(StoreConcertRequest $request): JsonResponse
    {
        $concert = Concert::create($request->validated());
        $concert->load('ticketCategories');

        return (new ConcertResource($concert))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateConcertRequest $request, int $id): ConcertResource
    {
        $concert = Concert::findOrFail($id);
        $concert->update($request->validated());
        $concert->load('ticketCategories');

        return new ConcertResource($concert);
    }

    public function destroy(int $id): JsonResponse
    {
        $concert = Concert::findOrFail($id);
        $concert->delete();

        return response()->json([
            'message' => 'Konser berhasil dihapus.',
        ]);
    }
}
