<?php

namespace Tests\Feature;

use App\Livewire\KostChat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class KostChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_returns_the_provider_reply(): void
    {
        Http::fake([
            '*api.groq.com*' => Http::response([
                'choices' => [['message' => ['content' => 'Piutang bulan ini Rp 0.']]],
            ]),
        ]);

        $user = User::factory()->create(['role' => 'owner']);

        $this->actingAs($user);

        Livewire::test(KostChat::class)
            ->set('input', 'Berapa piutang bulan ini?')
            ->call('send')
            ->call('toggle')
            ->assertSee('Piutang bulan ini Rp 0.');

        Http::assertSent(fn ($request): bool => str_contains($request->url(), 'api.groq.com')
            && $request['messages'][0]['role'] === 'system');
    }

    public function test_assistant_shows_a_friendly_message_when_the_key_is_rejected(): void
    {
        Http::fake([
            '*api.groq.com*' => Http::response(['error' => 'invalid api key'], 401),
        ]);

        $user = User::factory()->create(['role' => 'owner']);

        $this->actingAs($user);

        Livewire::test(KostChat::class)
            ->set('input', 'Halo')
            ->call('send')
            ->call('toggle')
            ->assertSee('API key tidak valid');
    }

    public function test_empty_message_is_ignored(): void
    {
        Http::fake();

        $user = User::factory()->create(['role' => 'owner']);

        $this->actingAs($user);

        Livewire::test(KostChat::class)
            ->set('input', '   ')
            ->call('send')
            ->assertCount('messages', 1);

        Http::assertNothingSent();
    }
}
