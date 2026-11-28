<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CatatanController extends Controller
{
    public function index(): View
    {
        $catatan = auth()->user()->catatan()->latest()->get();

        return view('catatan.index', compact('catatan'));
    }

    public function create(): View
    {
        return view('catatan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
        ]);

        $request->user()->catatan()->create($validated);

        return redirect()->route('catatan.index')->with('sukses', 'Catatan berhasil disimpan!');
    }

    public function edit(Catatan $catatan): View
    {
        Gate::authorize('view', $catatan);

        return view('catatan.edit', compact('catatan'));
    }

    public function update(Request $request, Catatan $catatan): RedirectResponse
    {
        Gate::authorize('update', $catatan);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
        ]);

        $catatan->update($validated);

        return redirect()->route('catatan.index')->with('sukses', 'Catatan berhasil diperbarui!');
    }

    public function destroy(Catatan $catatan): RedirectResponse
    {
        Gate::authorize('delete', $catatan);

        $catatan->delete();

        return redirect()->route('catatan.index')->with('sukses', 'Catatan berhasil dihapus!');
    }
}
