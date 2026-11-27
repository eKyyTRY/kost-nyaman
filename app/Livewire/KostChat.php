<?php

namespace App\Livewire;

use App\Services\KostAssistant;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class KostChat extends Component
{
    /**
     * @var array<int, array{role: string, content: string}>
     */
    public array $messages = [];

    public string $input = '';

    public bool $open = false;

    public function mount(): void
    {
        $name = auth()->user()?->name ?? 'Kak';

        $this->messages = [
            [
                'role' => 'assistant',
                'content' => "Halo {$name}! Saya Asisten Kost. Tanya apa saja soal kamar, tagihan, atau laba kost Anda.",
            ],
        ];
    }

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    public function send(KostAssistant $assistant): void
    {
        $text = trim($this->input);

        if ($text === '') {
            return;
        }

        if (mb_strlen($text) > 500) {
            $this->addError('input', 'Pesan maksimal 500 karakter.');

            return;
        }

        $rateKey = 'kost-chat:'.auth()->id();

        if (RateLimiter::tooManyAttempts($rateKey, 15)) {
            $this->addError('input', 'Terlalu banyak pesan. Coba lagi sebentar.');

            return;
        }

        RateLimiter::hit($rateKey, 60);

        $this->messages[] = ['role' => 'user', 'content' => $text];
        $this->input = '';

        try {
            $reply = $assistant->reply($this->messages);
        } catch (\Throwable $exception) {
            report($exception);

            $reply = str_contains($exception->getMessage(), 'API key')
                ? 'Asisten belum aktif karena API key tidak valid. Hubungi pengelola aplikasi.'
                : 'Maaf, asisten sedang tidak bisa dihubungi. Coba lagi sebentar.';
        }

        $this->messages[] = ['role' => 'assistant', 'content' => $reply];
        $this->messages = array_slice($this->messages, -12);
    }

    public function render()
    {
        return view('livewire.kost-chat');
    }
}
