<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Barryvdh\DomPDF\Facade\Pdf;

class BuktiPendaftaranController extends Controller
{
    public function cetak($token)
    {
        // Cari pendaftaran berdasarkan token rahasia
        $pendaftaran = Pendaftaran::where('token_cetak', $token)
            ->firstOrFail();

        // Buat PDF
        $pdf = Pdf::loadView('ppdb-bukti', compact('pendaftaran'));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream(
            'Bukti-Pendaftaran-' .
            $pendaftaran->nomor_pendaftaran . '.pdf'
        );
    }
}