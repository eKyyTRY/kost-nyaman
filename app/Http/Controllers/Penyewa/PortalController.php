<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Contract;
use App\Models\Payment;
use App\Models\Penghuni;
use App\Services\PaymentProofService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $penghuni = $this->penghuni($request);
        $contract = $this->currentContract($penghuni);

        $tagihan = $penghuni->payments()
            ->with('contract.room')
            ->latest('periode')
            ->limit(5)
            ->get();

        $belumLunas = $penghuni->payments()
            ->whereIn('payments.status', ['belum_lunas', 'terlambat', 'menunggu_verifikasi'])
            ->get();

        $keluhan = $penghuni->complaints()
            ->latest()
            ->limit(5)
            ->get();

        return view('penyewa.dashboard', [
            'penghuni' => $penghuni,
            'contract' => $contract,
            'tagihan' => $tagihan,
            'totalBelumLunas' => $belumLunas->sum(fn (Payment $payment) => $payment->total()),
            'jumlahBelumLunas' => $belumLunas->count(),
            'keluhan' => $keluhan,
            'jumlahKeluhanAktif' => $penghuni->complaints()->whereIn('status', ['baru', 'diproses'])->count(),
        ]);
    }

    public function tagihan(Request $request): View
    {
        $penghuni = $this->penghuni($request);

        return view('penyewa.tagihan', [
            'penghuni' => $penghuni,
            'contract' => $this->currentContract($penghuni),
            'payments' => $penghuni->payments()
                ->with('contract.room')
                ->orderByDesc('periode')
                ->get(),
        ]);
    }

    public function uploadBukti(Request $request, Payment $payment): RedirectResponse
    {
        $penghuni = $this->penghuni($request);

        abort_if($payment->contract?->penghuni_id !== $penghuni->id, 404);

        if (in_array($payment->status, ['lunas', 'batal'], true)) {
            return back()->withErrors(['bukti' => 'Tagihan ini sudah lunas atau dibatalkan.']);
        }

        $data = $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'metode_bayar' => ['required', 'in:transfer,qris,dompet_digital,cash'],
            'tanggal_pembayaran' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $path = $request->file('bukti')->store('bukti-bayar', 'public');

        $payment->update([
            'bukti_bayar' => $path,
            'metode_bayar' => $data['metode_bayar'],
            'tanggal_pembayaran' => $data['tanggal_pembayaran'],
            'status' => 'menunggu_verifikasi',
        ]);

        app(PaymentProofService::class)->record($payment->refresh(), $path, $request->user()->id);

        return back()->with('status', 'Bukti pembayaran terkirim. Menunggu verifikasi pemilik kost.');
    }

    public function keluhan(Request $request): View
    {
        $penghuni = $this->penghuni($request);

        return view('penyewa.keluhan', [
            'penghuni' => $penghuni,
            'contract' => $this->currentContract($penghuni),
            'complaints' => $penghuni->complaints()->latest()->get(),
        ]);
    }

    public function storeKeluhan(Request $request): RedirectResponse
    {
        $penghuni = $this->penghuni($request);
        $contract = $this->currentContract($penghuni);

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:listrik,air,internet,kebersihan,perbaikan,lainnya'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'prioritas' => ['required', 'in:rendah,sedang,tinggi'],
        ]);

        Complaint::create([
            ...$data,
            'penghuni_id' => $penghuni->id,
            'room_id' => $contract?->room_id,
            'status' => 'baru',
        ]);

        return back()->with('status', 'Keluhan terkirim. Pemilik kost akan menindaklanjutinya.');
    }

    public function kontrak(Request $request): View
    {
        $penghuni = $this->penghuni($request);

        return view('penyewa.kontrak', [
            'penghuni' => $penghuni,
            'contracts' => $penghuni->contracts()
                ->with(['property', 'room'])
                ->orderByDesc('tanggal_mulai')
                ->get(),
        ]);
    }

    private function penghuni(Request $request): Penghuni
    {
        return $request->user()->penghuni;
    }

    private function currentContract(Penghuni $penghuni): ?Contract
    {
        return $penghuni->activeContract
            ?? $penghuni->contracts()->with(['property', 'room'])->latest('id')->first();
    }
}
