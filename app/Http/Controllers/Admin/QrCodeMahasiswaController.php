<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeMahasiswaController extends Controller
{
    /**
     * Memastikan hanya admin yang bisa mengakses QR Code.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    /**
     * Menampilkan QR Code bersama mahasiswa.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $url = route('portal.mahasiswa');

        $result = $this->generateQrCode($url);

        $qrCode = base64_encode($result->getString());

        return view('admin.qr-code.index', compact('qrCode', 'url'));
    }

    /**
     * Mengunduh QR Code dalam format PNG.
     */
    public function download()
    {
        $this->authorizeAdmin();

        $url = route('portal.mahasiswa');

        $result = $this->generateQrCode($url);

        return response($result->getString(), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="qr-code-portal-mahasiswa.png"',
        ]);
    }

    /**
     * Membuat gambar QR Code.
     */
    private function generateQrCode(string $url)
    {
        return (new Builder(
            writer: new PngWriter(),
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 350,
            margin: 15,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        ))->build();
    }
}
