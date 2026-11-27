<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConcertRequest;
use App\Http\Requests\UpdateConcertRequest;
use App\Models\Concert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConcertController extends Controller
{
    public function index(Request $request): View
    {
        $concerts = Concert::with('ticketCategories')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ILIKE', "%{$search}%")
                        ->orWhere('artist_lineup', 'ILIKE', "%{$search}%")
                        ->orWhere('venue', 'ILIKE', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->orderBy('event_date')
            ->paginate(10)
            ->appends($request->query());

        return view('concerts.index', compact('concerts'));
    }

    public function show(Concert $concert): View
    {
        $concert->load('ticketCategories');

        return view('concerts.show', compact('concert'));
    }

    public function create(): View
    {
        return view('concerts.create');
    }

    public function store(StoreConcertRequest $request): RedirectResponse
    {
        $concert = Concert::create($request->validated());

        return redirect()->route('concerts.show', $concert)
            ->with('success', 'Konser berhasil ditambahkan.');
    }

    public function edit(Concert $concert): View
    {
        return view('concerts.edit', compact('concert'));
    }

    public function update(UpdateConcertRequest $request, Concert $concert): RedirectResponse
    {
        $concert->update($request->validated());

        return redirect()->route('concerts.show', $concert)
            ->with('success', 'Data konser berhasil diperbarui.');
    }

    public function destroy(Concert $concert): RedirectResponse
    {
        $concert->delete();

        return redirect()->route('concerts.index')
            ->with('success', 'Konser berhasil dihapus.');
    }
}
