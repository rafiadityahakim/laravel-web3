<?php

namespace App\Http\Controllers;

use App\Queries\CatatanQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CatatanCsvController extends Controller
{
    public function export(Request $request, CatatanQuery $catatanQuery): StreamedResponse
    {
        $filters = $catatanQuery->filters($request);
        $notes = $catatanQuery->forUser($request->user(), $filters);

        return response()->streamDownload(function () use ($notes): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new RuntimeException('File ekspor CSV tidak dapat dibuat.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['judul', 'isi'], ',', '"', '');

            foreach ($notes->cursor() as $note) {
                fputcsv($stream, [
                    $this->safeSpreadsheetValue($note->judul),
                    $this->safeSpreadsheetValue($note->isi),
                ], ',', '"', '');
            }

            fclose($stream);
        }, 'catatan-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $stream = fopen($validated['file']->getRealPath(), 'rb');

        if ($stream === false) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        try {
            $headers = fgetcsv($stream, null, ',', '"', '');

            if ($headers === false || $headers === [null]) {
                throw ValidationException::withMessages([
                    'file' => 'File CSV kosong.',
                ]);
            }

            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]) ?? (string) $headers[0];
            $headers = array_map(
                static fn (mixed $header): string => mb_strtolower(trim((string) $header)),
                $headers,
            );

            if (count($headers) !== count(array_unique($headers))
                || ! in_array('judul', $headers, true)
                || ! in_array('isi', $headers, true)) {
                throw ValidationException::withMessages([
                    'file' => 'Header CSV harus memuat kolom judul dan isi yang unik.',
                ]);
            }

            $judulIndex = array_search('judul', $headers, true);
            $isiIndex = array_search('isi', $headers, true);
            $rows = [];
            $line = 1;

            while (($row = fgetcsv($stream, null, ',', '"', '')) !== false) {
                $line++;

                if ($row === [null] || count(array_filter(
                    $row,
                    static fn (mixed $value): bool => trim((string) $value) !== '',
                )) === 0) {
                    continue;
                }

                if (count($rows) >= 500) {
                    throw ValidationException::withMessages([
                        'file' => 'Impor dibatasi maksimal 500 catatan dalam satu file.',
                    ]);
                }

                if (count($row) > count($headers)) {
                    throw ValidationException::withMessages([
                        'file' => "Format CSV tidak sesuai pada baris {$line}.",
                    ]);
                }

                $note = [
                    'judul' => trim((string) ($row[$judulIndex] ?? '')),
                    'isi' => trim((string) ($row[$isiIndex] ?? '')),
                ];
                $validator = Validator::make($note, [
                    'judul' => ['required', 'string', 'max:255'],
                    'isi' => ['required', 'string'],
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        'file' => "Baris {$line}: ".$validator->errors()->first(),
                    ]);
                }

                $rows[] = $note;
            }

            if ($rows === []) {
                throw ValidationException::withMessages([
                    'file' => 'CSV tidak berisi catatan untuk diimpor.',
                ]);
            }

            DB::transaction(function () use ($request, $rows): void {
                $request->user()->catatan()->createMany($rows);
            });
        } finally {
            fclose($stream);
        }

        return redirect()
            ->route('catatan.index')
            ->with('sukses', count($rows).' catatan berhasil diimpor.');
    }

    private function safeSpreadsheetValue(string $value): string
    {
        if (preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
