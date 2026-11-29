<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatatanAttachmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_upload_and_download_a_private_attachment(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('catatan.store'), [
            'judul' => 'Materi kuliah',
            'isi' => 'Isi materi',
            'lampiran' => UploadedFile::fake()->createWithContent('lecture.pdf', "%PDF-1.4\nMateri"),
        ]);

        $response->assertRedirect(route('catatan.index'));
        $note = $user->catatan()->firstOrFail();
        Storage::disk('local')->assertExists($note->attachment_path);
        Storage::disk('public')->assertMissing($note->attachment_path);

        $this->get(route('catatan.attachment', $note))
            ->assertOk()
            ->assertDownload('lecture.pdf');
    }

    public function test_users_cannot_download_another_users_attachment(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $path = 'catatan/'.$owner->id.'/lecture.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\nMateri");
        $note = $owner->catatan()->create([
            'judul' => 'Materi pribadi',
            'isi' => 'Isi',
            'attachment_path' => $path,
            'attachment_name' => 'lecture.pdf',
        ]);

        $this->actingAs($otherUser)
            ->get(route('catatan.attachment', $note))
            ->assertForbidden();
    }

    public function test_invalid_attachment_files_are_rejected_without_creating_a_note(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('catatan.create'))
            ->post(route('catatan.store'), [
                'judul' => 'Materi kuliah',
                'isi' => 'Isi materi',
                'lampiran' => UploadedFile::fake()->createWithContent('malware.exe', 'not a PDF'),
            ])
            ->assertRedirect(route('catatan.create'))
            ->assertSessionHasErrors('lampiran');

        $this->assertDatabaseMissing('catatan', ['judul' => 'Materi kuliah']);
        $this->assertSame(0, $user->catatan()->count());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_replacing_or_removing_an_attachment_cleans_up_the_previous_file(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $oldPath = 'catatan/'.$user->id.'/old.pdf';
        Storage::disk('local')->put($oldPath, "%PDF-1.4\nOld");
        $note = $user->catatan()->create([
            'judul' => 'Materi kuliah',
            'isi' => 'Isi materi',
            'attachment_path' => $oldPath,
            'attachment_name' => 'old.pdf',
        ]);

        $this->actingAs($user)->put(route('catatan.update', $note), [
            'judul' => $note->judul,
            'isi' => $note->isi,
            'lampiran' => UploadedFile::fake()->createWithContent('new.pdf', "%PDF-1.4\nNew"),
        ])->assertRedirect(route('catatan.index'));

        $note->refresh();
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($note->attachment_path);

        $replacementPath = $note->attachment_path;
        $this->put(route('catatan.update', $note), [
            'judul' => $note->judul,
            'isi' => $note->isi,
            'hapus_lampiran' => '1',
        ])->assertRedirect(route('catatan.index'));

        $note->refresh();
        $this->assertNull($note->attachment_path);
        Storage::disk('local')->assertMissing($replacementPath);
    }

    public function test_deleting_a_note_removes_its_attachment(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $path = 'catatan/'.$user->id.'/lecture.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\nMateri");
        $note = $user->catatan()->create([
            'judul' => 'Materi kuliah',
            'isi' => 'Isi materi',
            'attachment_path' => $path,
            'attachment_name' => 'lecture.pdf',
        ]);

        $this->actingAs($user)
            ->delete(route('catatan.destroy', $note))
            ->assertRedirect(route('catatan.index'));

        $this->assertDatabaseMissing('catatan', ['id' => $note->id]);
        Storage::disk('local')->assertMissing($path);
    }
}
