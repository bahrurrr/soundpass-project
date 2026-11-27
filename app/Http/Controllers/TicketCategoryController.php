<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketCategoryRequest;
use App\Models\Concert;
use App\Models\TicketCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketCategoryController extends Controller
{
    public function index(): View
    {
        $categories = TicketCategory::with('concert')
            ->orderBy('concert_id')
            ->paginate(10)
            ->appends(request()->query());

        return view('ticket-categories.index', compact('categories'));
    }

    public function create(): View
    {
        $concerts = Concert::orderBy('title')->get();

        return view('ticket-categories.create', compact('concerts'));
    }

    public function store(StoreTicketCategoryRequest $request): RedirectResponse
    {
        TicketCategory::create($request->validated());

        return redirect()->route('ticket-categories.index')
            ->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function edit(TicketCategory $ticketCategory): View
    {
        $concerts = Concert::orderBy('title')->get();

        return view('ticket-categories.edit', compact('ticketCategory', 'concerts'));
    }

    public function update(StoreTicketCategoryRequest $request, TicketCategory $ticketCategory): RedirectResponse
    {
        $ticketCategory->update($request->validated());

        return redirect()->route('ticket-categories.index')
            ->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    public function destroy(TicketCategory $ticketCategory): RedirectResponse
    {
        $ticketCategory->delete();

        return redirect()->route('ticket-categories.index')
            ->with('success', 'Kategori tiket berhasil dihapus.');
    }
}
