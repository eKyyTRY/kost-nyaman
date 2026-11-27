<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Repair;
use App\Models\Room;
use App\Models\User;
use App\Support\Access;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class KostAssistant
{
    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function reply(array $messages): string
    {
        $key = config('services.assistant.key');

        if (blank($key)) {
            throw new RuntimeException('API key asisten belum diatur.');
        }

        $baseUrl = rtrim((string) config('services.assistant.base_url'), '/');

        $response = Http::withToken($key)
            ->acceptJson()
            ->timeout(45)
            ->post($baseUrl.'/chat/completions', [
                'model' => config('services.assistant.model'),
                'temperature' => 0.3,
                'max_tokens' => 600,
                'messages' => [
                    ['role' => 'system', 'content' => $this->systemPrompt()],
                    ...$this->history($messages),
                ],
            ]);

        if ($response->status() === 401) {
            throw new RuntimeException('API key asisten ditolak.');
        }

        if ($response->failed()) {
            throw new RuntimeException('Penyedia AI mengembalikan error '.$response->status().'.');
        }

        $content = trim((string) $response->json('choices.0.message.content'));

        return $content !== '' ? $content : 'Maaf, saya belum bisa menjawab itu.';
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array<int, array{role: string, content: string}>
     */
    private function history(array $messages): array
    {
        return collect($messages)
            ->filter(fn (array $message): bool => in_array($message['role'] ?? '', ['user', 'assistant'], true)
                && filled($message['content'] ?? null))
            ->take(-10)
            ->map(fn (array $message): array => [
                'role' => $message['role'],
                'content' => mb_substr($message['content'], 0, 2000),
            ])
            ->values()
            ->all();
    }

    private function systemPrompt(): string
    {
        $brand = config('kost.name', 'KostNyaman');

        return <<<PROMPT
        Kamu adalah "Asisten Kost", chatbot di dalam aplikasi manajemen kost {$brand}.
        Aplikasi ini dipakai pemilik kost untuk mengelola kamar, kontrak sewa, tagihan, pengeluaran, keluhan, dan laba.

        Data yang boleh kamu pakai (hanya ringkasan milik pengguna ini):
        {$this->contextSummary()}

        Aturan menjawab:
        - Gunakan bahasa Indonesia yang santai tapi sopan.
        - Jawab singkat: maksimal 4 kalimat atau 4 poin.
        - Jangan mengarang angka. Kalau data tidak ada di ringkasan, bilang belum tersedia dan sarankan menu yang relevan.
        - Jangan membahas properti atau pengguna lain.
        - Format uang dengan "Rp" dan pemisah ribuan titik.
        - Kalau ditanya di luar topik kost atau aplikasi ini, arahkan kembali dengan singkat.
        PROMPT;
    }

    private function contextSummary(): string
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return '- Tidak ada pengguna aktif.';
        }

        $propertyIds = Access::propertyIds();
        $bulanIni = now()->format('Y-m');
        $lines = [];

        if ($user->isOwner()) {
            $totalRooms = Room::whereIn('property_id', $propertyIds)->count();
            $occupiedRooms = Room::whereIn('property_id', $propertyIds)->where('status', 'terisi')->count();
            $vacantRooms = Room::whereIn('property_id', $propertyIds)->where('status', 'kosong')->count();

            $unpaidQuery = Payment::whereIn('status', ['belum_lunas', 'terlambat'])
                ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds));

            $income = Payment::where('periode', $bulanIni)
                ->where('status', 'lunas')
                ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds))
                ->sum('nominal');

            $expense = Expense::whereIn('property_id', $propertyIds)
                ->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)
                ->sum('nominal');

            $newComplaints = Complaint::where('status', 'baru')
                ->whereHas('room', fn ($query) => $query->whereIn('property_id', $propertyIds))
                ->count();

            $activeRepairs = Repair::whereIn('status', ['menunggu', 'dikerjakan'])
                ->whereHas('room', fn ($query) => $query->whereIn('property_id', $propertyIds))
                ->count();

            $lines[] = '- Peran: pemilik kost';
            $lines[] = '- Jumlah properti: '.count($propertyIds);
            $lines[] = "- Kamar: {$occupiedRooms} terisi, {$vacantRooms} kosong, total {$totalRooms}";
            $lines[] = '- Tagihan belum lunas: '.(clone $unpaidQuery)->count()
                .' senilai Rp '.number_format((float) (clone $unpaidQuery)->sum('nominal'), 0, ',', '.');
            $lines[] = '- Pemasukan bulan ini: Rp '.number_format((float) $income, 0, ',', '.');
            $lines[] = '- Pengeluaran bulan ini: Rp '.number_format((float) $expense, 0, ',', '.');
            $lines[] = '- Laba bersih bulan ini: Rp '.number_format((float) ($income - $expense), 0, ',', '.');
            $lines[] = "- Keluhan baru: {$newComplaints}; perbaikan berjalan: {$activeRepairs}";
        } else {
            $lines[] = '- Peran: admin platform';
            $lines[] = '- Jumlah pemilik kost: '.User::where('role', 'owner')->count();
            $lines[] = '- Jumlah properti terdaftar: '.Property::count();
            $lines[] = '- Jumlah kamar terdaftar: '.Room::count();
            $lines[] = '- Properti tanpa pemilik: '.Property::doesntHave('users')->count();
        }

        return implode("\n", $lines);
    }
}
