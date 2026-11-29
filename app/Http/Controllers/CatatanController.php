<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use App\Models\User;
use App\Queries\CatatanQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CatatanController extends Controller
{
    public function index(Request $request, CatatanQuery $catatanQuery): View
    {
        $filters = $catatanQuery->filters($request);
        $user = $request->user();
        $catatan = $catatanQuery->forUser($user, $filters)
            ->paginate(9)
            ->withQueryString();
        $activeCount = $user->catatan()->whereNull('archived_at')->count();
        $archivedCount = $user->catatan()->whereNotNull('archived_at')->count();

        return view('catatan.index', compact('catatan', 'filters', 'activeCount', 'archivedCount'));
    }

    public function create(): View
    {
        return view('catatan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->noteRules());
        $attributes = Arr::only($validated, ['judul', 'isi']);

        if ($request->hasFile('lampiran')) {
            $attributes += $this->attachmentAttributes($request->file('lampiran'), $request->user());
        }

        $request->user()->catatan()->create($attributes);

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

        $validated = $request->validate($this->noteRules() + [
            'hapus_lampiran' => ['sometimes', 'boolean'],
        ]);

        $attributes = Arr::only($validated, ['judul', 'isi']);
        $previousAttachmentPath = $catatan->attachment_path;

        if ($request->hasFile('lampiran')) {
            $attributes += $this->attachmentAttributes($request->file('lampiran'), $request->user());
        } elseif ($request->boolean('hapus_lampiran')) {
            $attributes['attachment_path'] = null;
            $attributes['attachment_name'] = null;
        }

        $catatan->update($attributes);

        if ($previousAttachmentPath !== $catatan->attachment_path) {
            $this->deleteAttachment($previousAttachmentPath);
        }

        return redirect()->route('catatan.index')->with('sukses', 'Catatan berhasil diperbarui!');
    }

    public function archive(Catatan $catatan): RedirectResponse
    {
        Gate::authorize('update', $catatan);

        $catatan->update(['archived_at' => now()]);

        return redirect()->route('catatan.index')->with('sukses', 'Catatan berhasil diarsipkan.');
    }

    public function restore(Catatan $catatan): RedirectResponse
    {
        Gate::authorize('update', $catatan);

        $catatan->update(['archived_at' => null]);

        return redirect()->route('catatan.index')->with('sukses', 'Catatan berhasil dipulihkan.');
    }

    public function destroy(Catatan $catatan): RedirectResponse
    {
        Gate::authorize('delete', $catatan);

        $attachmentPath = $catatan->attachment_path;
        $catatan->delete();
        $this->deleteAttachment($attachmentPath);

        return redirect()->route('catatan.index')->with('sukses', 'Catatan berhasil dihapus!');
    }

    public function downloadAttachment(Catatan $catatan): StreamedResponse
    {
        Gate::authorize('view', $catatan);

        abort_unless(
            $catatan->attachment_path !== null
                && Storage::disk('local')->exists($catatan->attachment_path),
            404,
        );

        return Storage::disk('local')->download(
            $catatan->attachment_path,
            $catatan->attachment_name ?? 'lampiran',
        );
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function noteRules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'lampiran' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'extensions:pdf,jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }

    /**
     * @return array{attachment_path: string, attachment_name: string}
     */
    private function attachmentAttributes(UploadedFile $file, User $user): array
    {
        $path = $file->store('catatan/'.$user->id, 'local');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Lampiran gagal disimpan. Silakan coba kembali.');
        }

        $originalName = basename(str_replace('\\', '/', $file->getClientOriginalName()));

        return [
            'attachment_path' => $path,
            'attachment_name' => Str::limit($originalName !== '' ? $originalName : 'lampiran', 255, ''),
        ];
    }

    private function deleteAttachment(?string $path): void
    {
        if ($path !== null && Storage::disk('local')->exists($path)) {
            if (! Storage::disk('local')->delete($path)) {
                throw new RuntimeException('Lampiran gagal dihapus dari penyimpanan.');
            }
        }
    }
}
