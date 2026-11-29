<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatatanArchiveSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_filters_notes_to_the_authenticated_owner(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $matching = $user->catatan()->create(['judul' => 'Biologi', 'isi' => 'Rangkuman sel']);
        $user->catatan()->create(['judul' => 'Matematika', 'isi' => 'Persamaan']);
        $otherUser->catatan()->create(['judul' => 'Biologi privat', 'isi' => 'Milik pengguna lain']);

        $response = $this->actingAs($user)
            ->get(route('catatan.index', ['q' => 'sel']));

        $response->assertOk()
            ->assertSee($matching->judul)
            ->assertDontSee('Matematika')
            ->assertDontSee('Biologi privat');
    }

    public function test_notes_can_be_sorted_and_paginated(): void
    {
        $user = User::factory()->create();
        $user->catatan()->create(['judul' => 'Beta', 'isi' => 'Isi']);
        $user->catatan()->create(['judul' => 'Alpha', 'isi' => 'Isi']);

        for ($number = 1; $number <= 9; $number++) {
            $user->catatan()->create(['judul' => "Catatan {$number}", 'isi' => 'Isi']);
        }

        $firstPage = $this->actingAs($user)->get(route('catatan.index', [
            'sort' => 'judul',
            'direction' => 'asc',
        ]));

        $firstPage->assertOk()
            ->assertSee('Menampilkan 1–9 dari 11 catatan')
            ->assertSee('sort=judul')
            ->assertSee('direction=asc')
            ->assertSee('page=2');

        $secondPage = $this->get(route('catatan.index', [
            'sort' => 'judul',
            'direction' => 'asc',
            'page' => 2,
        ]));

        $secondPage->assertOk()
            ->assertSee('Menampilkan 10–11 dari 11 catatan')
            ->assertSee('Catatan 9');

        $content = $firstPage->getContent();
        $this->assertLessThan(
            strpos($content, '>Catatan 2</h2>'),
            strpos($content, '>Catatan 1</h2>'),
        );
    }

    public function test_notes_can_be_archived_and_restored(): void
    {
        $user = User::factory()->create();
        $note = $user->catatan()->create(['judul' => 'Arsipkan', 'isi' => 'Isi']);
        $this->actingAs($user);

        $this->patch(route('catatan.archive', $note))
            ->assertRedirect(route('catatan.index'))
            ->assertSessionHas('sukses', 'Catatan berhasil diarsipkan.');

        $this->get(route('catatan.index'))->assertDontSee('Arsipkan');
        $this->get(route('catatan.index', ['tab' => 'archived']))
            ->assertOk()
            ->assertSee('Arsipkan');

        $this->patch(route('catatan.restore', $note))
            ->assertRedirect(route('catatan.index'))
            ->assertSessionHas('sukses', 'Catatan berhasil dipulihkan.');

        $this->assertDatabaseHas('catatan', [
            'id' => $note->id,
            'archived_at' => null,
            'user_id' => $user->id,
        ]);
    }

    public function test_users_cannot_archive_or_restore_another_users_note(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $note = $owner->catatan()->create(['judul' => 'Milik owner', 'isi' => 'Isi']);

        $this->actingAs($otherUser)
            ->patch(route('catatan.archive', $note))
            ->assertForbidden();

        $this->patch(route('catatan.restore', $note))->assertForbidden();

        $this->assertDatabaseHas('catatan', [
            'id' => $note->id,
            'archived_at' => null,
            'user_id' => $owner->id,
        ]);
    }

    public function test_unallowlisted_note_filters_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('catatan.index', ['sort' => 'password']))
            ->assertSessionHasErrors('sort');

        $this->get(route('catatan.index', ['direction' => 'random']))
            ->assertSessionHasErrors('direction');

        $this->get(route('catatan.index', ['tab' => 'all']))
            ->assertSessionHasErrors('tab');
    }

    public function test_note_content_is_escaped_in_the_list(): void
    {
        $user = User::factory()->create();
        $user->catatan()->create([
            'judul' => '<script>alert("title")</script>',
            'isi' => '<script>alert("body")</script>',
        ]);

        $this->actingAs($user)
            ->get(route('catatan.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false);
    }
}
