<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CatatanCsvTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_import_csv_notes(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent(
            'catatan.csv',
            "\xEF\xBB\xBFjudul,isi\nBiologi,\"Catatan, tentang sel\"\n",
        );

        $this->actingAs($user)
            ->post(route('catatan.import'), ['file' => $file])
            ->assertRedirect(route('catatan.index'))
            ->assertSessionHas('sukses', '1 catatan berhasil diimpor.');

        $this->assertDatabaseHas('catatan', [
            'user_id' => $user->id,
            'judul' => 'Biologi',
            'isi' => 'Catatan, tentang sel',
        ]);
    }

    public function test_invalid_csv_rows_are_rejected_without_partially_importing_notes(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent(
            'catatan.csv',
            "judul,isi\nValid,Catatan valid\n,\"Catatan tanpa judul\"\n",
        );

        $this->actingAs($user)
            ->from(route('catatan.index'))
            ->post(route('catatan.import'), ['file' => $file])
            ->assertRedirect(route('catatan.index'))
            ->assertSessionHasErrors('file');

        $this->assertSame(0, $user->catatan()->count());
    }

    public function test_csv_export_contains_only_the_users_active_notes_and_neutralizes_formulas(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->catatan()->create(['judul' => '=1+1', 'isi' => 'Isi aktif']);
        $user->catatan()->create([
            'judul' => 'Catatan arsip',
            'isi' => 'Tidak diekspor',
            'archived_at' => now(),
        ]);
        $otherUser->catatan()->create(['judul' => 'Milik pengguna lain', 'isi' => 'Rahasia']);

        $response = $this->actingAs($user)->get(route('catatan.export'));

        $response->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertDownload();

        $content = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBFjudul,isi", $content);
        $this->assertStringContainsString("'=1+1", $content);
        $this->assertStringContainsString('Isi aktif', $content);
        $this->assertStringNotContainsString('Catatan arsip', $content);
        $this->assertStringNotContainsString('Milik pengguna lain', $content);
    }

    public function test_csv_import_rejects_duplicate_or_missing_headers(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent(
            'catatan.csv',
            "judul,judul\nCatatan,Isi\n",
        );

        $this->actingAs($user)
            ->from(route('catatan.index'))
            ->post(route('catatan.import'), ['file' => $file])
            ->assertRedirect(route('catatan.index'))
            ->assertSessionHasErrors('file');

        $this->assertSame(0, $user->catatan()->count());
    }
}
