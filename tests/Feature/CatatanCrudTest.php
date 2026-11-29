<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatatanCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_catatan_can_be_created_and_validation_is_applied(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('catatan.store'), [
            'judul' => 'Catatan pertama',
            'isi' => 'Isi catatan',
            'user_id' => $otherUser->id,
        ]);

        $response->assertRedirect(route('catatan.index'));
        $response->assertSessionHas('sukses', 'Catatan berhasil disimpan!');
        $this->assertDatabaseHas('catatan', [
            'judul' => 'Catatan pertama',
            'isi' => 'Isi catatan',
            'user_id' => $user->id,
        ]);

        $this->from(route('catatan.create'))
            ->post(route('catatan.store'), ['judul' => '', 'isi' => ''])
            ->assertRedirect(route('catatan.create'))
            ->assertSessionHasErrors(['judul', 'isi']);
    }

    public function test_a_catatan_can_be_edited(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $catatan = $user->catatan()->create(['judul' => 'Judul lama', 'isi' => 'Isi lama']);

        $this->get(route('catatan.edit', $catatan))
            ->assertOk()
            ->assertSee('Judul lama');

        $this->put(route('catatan.update', $catatan), [
            'judul' => 'Judul baru',
            'isi' => 'Isi baru',
        ])->assertRedirect(route('catatan.index'))
            ->assertSessionHas('sukses', 'Catatan berhasil diperbarui!');

        $this->assertDatabaseHas('catatan', [
            'id' => $catatan->id,
            'judul' => 'Judul baru',
            'isi' => 'Isi baru',
        ]);
    }

    public function test_a_catatan_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $catatan = $user->catatan()->create(['judul' => 'Hapus saya', 'isi' => 'Isi catatan']);

        $this->delete(route('catatan.destroy', $catatan))
            ->assertRedirect(route('catatan.index'))
            ->assertSessionHas('sukses', 'Catatan berhasil dihapus!');

        $this->assertDatabaseMissing('catatan', ['id' => $catatan->id]);
    }

    public function test_guests_are_redirected_to_login_for_catatan(): void
    {
        $this->get(route('catatan.index'))
            ->assertRedirect(route('login'));
    }

    public function test_guests_cannot_create_catatan(): void
    {
        $this->post(route('catatan.store'), [
            'judul' => 'Catatan tanpa login',
            'isi' => 'Isi catatan',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('catatan', ['judul' => 'Catatan tanpa login']);
    }

    public function test_guests_cannot_access_any_catatan_route(): void
    {
        $owner = User::factory()->create();
        $catatan = $owner->catatan()->create([
            'judul' => 'Catatan pribadi',
            'isi' => 'Isi pribadi',
        ]);

        $this->get(route('catatan.index'))->assertRedirect(route('login'));
        $this->get(route('catatan.create'))->assertRedirect(route('login'));
        $this->get(route('catatan.edit', $catatan))->assertRedirect(route('login'));
        $this->put(route('catatan.update', $catatan), [
            'judul' => 'Tidak boleh berubah',
            'isi' => 'Isi baru',
        ])->assertRedirect(route('login'));
        $this->delete(route('catatan.destroy', $catatan))->assertRedirect(route('login'));
        $this->patch(route('catatan.archive', $catatan))->assertRedirect(route('login'));
        $this->patch(route('catatan.restore', $catatan))->assertRedirect(route('login'));
        $this->get(route('catatan.attachment', $catatan))->assertRedirect(route('login'));
        $this->post(route('catatan.import'))->assertRedirect(route('login'));
        $this->get(route('catatan.export'))->assertRedirect(route('login'));

        $this->assertDatabaseHas('catatan', [
            'id' => $catatan->id,
            'judul' => 'Catatan pribadi',
            'user_id' => $owner->id,
        ]);
    }

    public function test_users_cannot_view_update_or_delete_another_users_catatan(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $catatan = $owner->catatan()->create([
            'judul' => 'Catatan rahasia',
            'isi' => 'Materi pribadi',
        ]);

        $this->actingAs($otherUser)
            ->get(route('catatan.index'))
            ->assertOk()
            ->assertSee('Mulai kumpulkan ide-idemu')
            ->assertDontSee('Catatan rahasia');

        $this->get(route('catatan.edit', $catatan))->assertForbidden();

        $this->put(route('catatan.update', $catatan), [
            'judul' => 'Judul diubah',
            'isi' => 'Isi diubah',
        ])->assertForbidden();

        $this->delete(route('catatan.destroy', $catatan))->assertForbidden();

        $this->assertDatabaseHas('catatan', [
            'id' => $catatan->id,
            'judul' => 'Catatan rahasia',
            'isi' => 'Materi pribadi',
            'user_id' => $owner->id,
        ]);
    }
}
