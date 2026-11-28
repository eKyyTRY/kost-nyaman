<?php

namespace App\Http\Controllers;

use App\Models\PaymentProof;
use App\Services\PaymentProofService;
use Illuminate\View\View;

class PaymentProofVerificationController extends Controller
{
    public function show(PaymentProof $proof, PaymentProofService $service): View
    {
        $proof->load('payment.contract.property');

        return view('verifikasi.bukti', [
            'proof' => $proof,
            'result' => $service->verify($proof),
        ]);
    }
}
