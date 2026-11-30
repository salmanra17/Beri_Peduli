<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\Komentar;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DonasiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kampanye_id' => 'required|exists:kampanyes,id',
            'jumlah_donasi' => 'required|numeric|min:1000',
            'metode_pembayaran' => 'required|string|max:100',
            'pesan' => 'nullable|string|max:500',
            'anonim' => 'nullable|boolean',
        ]);

        $kampanye = Kampanye::findOrFail($validated['kampanye_id']);

        if ($kampanye->isSelesai()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => __('Kampanye ini sudah selesai dan tidak menerima donasi lagi.'),
                ], 422);
            }

            return back()
                ->with('error', __('Kampanye ini sudah selesai dan tidak menerima donasi lagi.'));
        }

        // Buat donasi dengan status 'menunggu' dulu
        $orderId = 'BPEDULI-'.strtoupper(Str::random(8)).'-'.time();

        $donasi = Donasi::create([
            'user_id' => auth()->id(),
            'kampanye_id' => $kampanye->id,
            'jumlah_donasi' => $validated['jumlah_donasi'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_pembayaran' => 'menunggu',
            'pesan' => $validated['pesan'] ?? null,
            'anonim' => $validated['anonim'] ?? false,
            'midtrans_order_id' => $orderId,
        ]);

        // Buat transaksi Midtrans (CoreApi VA/QR atau Snap)
        try {
            $midtrans = new MidtransService;
            $paymentData = $midtrans->createPayment($donasi);

            $donasi->update([
                'midtrans_snap_token' => $paymentData['snap_token'],
                'midtrans_va_number' => $paymentData['va_number'],
                'midtrans_bill_code' => $paymentData['bill_code'],
                'midtrans_payment_url' => $paymentData['payment_url'],
                'midtrans_qr_url' => $paymentData['qr_url'],
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans payment error: '.$e->getMessage());
            $donasi->delete();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => __('Gagal menghubungi payment gateway. Silakan coba lagi.'),
                ], 500);
            }

            return back()->with('error', __('Gagal menghubungi payment gateway. Silakan coba lagi.'));
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'donasi_id' => $donasi->id,
                'order_id' => $donasi->midtrans_order_id,
                'jumlah_donasi' => (int) $donasi->jumlah_donasi,
                'jumlah_format' => 'Rp'.number_format($donasi->jumlah_donasi, 0, ',', '.'),
                'metode_pembayaran' => $donasi->metode_pembayaran,
                'bank' => $paymentData['bank'] ?? $donasi->metode_pembayaran,
                'va_number' => $donasi->midtrans_va_number,
                'bill_code' => $donasi->midtrans_bill_code,
                'qr_url' => $donasi->midtrans_qr_url,
                'payment_url' => $donasi->midtrans_payment_url,
                'is_sandbox' => ! config('midtrans.is_production'),
                'created_at' => $donasi->created_at->toIso8601String(),
                'expires_at' => $donasi->created_at->copy()->addHours(24)->toIso8601String(),
                'check_status_url' => route('donasi.check-status', $donasi->id),
                'simulate_url' => route('donasi.simulate-success', $donasi->id),
            ]);
        }

        return redirect()->route('donasi.payment', $donasi->id);
    }

    /**
     * Halaman pembayaran Midtrans Snap.
     */
    public function payment(Donasi $donasi)
    {
        // Pastikan donasi milik user yang login
        if ($donasi->user_id !== auth()->id()) {
            abort(403);
        }

        if ($donasi->isExpired()) {
            $donasi->update(['status_pembayaran' => 'gagal']);
        }

        if ($donasi->status_pembayaran === 'gagal') {
            $redirectRoute = request('from') === 'riwayat'
                ? route('donasi.history')
                : route('kampanye.show', $donasi->kampanye_id);

            return redirect($redirectRoute)
                ->with('error', __('Batas waktu pembayaran 24 jam telah berakhir. Status donasi berubah menjadi gagal.'));
        }

        if ($donasi->status_pembayaran !== 'menunggu') {
            return redirect()->route('kampanye.show', $donasi->kampanye_id)
                ->with('info', __('Pembayaran ini sudah diproses.'));
        }

        return view('donasi.payment', compact('donasi'));
    }

    /**
     * Cek status pembayaran donasi (dipanggil AJAX oleh modal Cek Status).
     */
    public function checkStatus(Donasi $donasi): JsonResponse
    {
        if ($donasi->user_id !== auth()->id() && auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $redirectUrl = request('from') === 'riwayat'
            ? route('donasi.history')
            : route('kampanye.show', $donasi->kampanye_id);

        if ($donasi->status_pembayaran === 'berhasil') {
            session()->flash('donasi_berhasil', true);
            session()->flash('donasi_jumlah', $donasi->jumlah_donasi);
            session()->flash('donasi_metode', $donasi->metode_pembayaran);
            session()->flash('donasi_anonim', $donasi->anonim);

            return response()->json([
                'status' => 'berhasil',
                'message' => 'Pembayaran berhasil dikonfirmasi!',
                'redirect_url' => $redirectUrl,
            ]);
        }

        if ($donasi->status_pembayaran === 'gagal') {
            return response()->json([
                'status' => 'gagal',
                'message' => __('Batas waktu pembayaran telah berakhir. Status donasi menjadi gagal.'),
                'redirect_url' => $redirectUrl,
            ]);
        }

        try {
            $midtrans = new MidtransService;
            $statusBaru = $midtrans->checkTransactionStatus($donasi->midtrans_order_id);

            if ($statusBaru === 'berhasil') {
                $this->prosesStatusBerhasil($donasi, 'berhasil');

                session()->flash('donasi_berhasil', true);
                session()->flash('donasi_jumlah', $donasi->jumlah_donasi);
                session()->flash('donasi_metode', $donasi->metode_pembayaran);
                session()->flash('donasi_anonim', $donasi->anonim);

                return response()->json([
                    'status' => 'berhasil',
                    'message' => 'Pembayaran berhasil dikonfirmasi!',
                    'redirect_url' => $redirectUrl,
                ]);
            }

            if ($statusBaru === 'gagal' || $donasi->isExpired()) {
                $donasi->update(['status_pembayaran' => 'gagal']);

                return response()->json([
                    'status' => 'gagal',
                    'message' => __('Batas waktu pembayaran telah berakhir atau transaksi dibatalkan.'),
                    'redirect_url' => $redirectUrl,
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('Midtrans checkStatus exception: '.$e->getMessage());

            if ($donasi->isExpired()) {
                $donasi->update(['status_pembayaran' => 'gagal']);

                return response()->json([
                    'status' => 'gagal',
                    'message' => __('Batas waktu pembayaran telah berakhir. Status donasi menjadi gagal.'),
                    'redirect_url' => $redirectUrl,
                ]);
            }
        }

        return response()->json([
            'status' => 'menunggu',
            'message' => 'Pembayaran belum diterima. Silakan selesaikan pembayaran terlebih dahulu.',
        ]);
    }

    /**
     * Simulasi pembayaran berhasil langsung (hanya untuk mode Sandbox / Demo).
     */
    public function simulateSuccess(Request $request, Donasi $donasi)
    {
        if (config('midtrans.is_production')) {
            abort(403);
        }

        if ($donasi->user_id !== auth()->id()) {
            abort(403);
        }

        $this->prosesStatusBerhasil($donasi, 'berhasil');

        session()->flash('donasi_berhasil', true);
        session()->flash('donasi_jumlah', $donasi->jumlah_donasi);
        session()->flash('donasi_metode', $donasi->metode_pembayaran);
        session()->flash('donasi_anonim', $donasi->anonim);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect_url' => route('kampanye.show', $donasi->kampanye_id),
            ]);
        }

        return redirect()->route('kampanye.show', $donasi->kampanye_id);
    }

    /**
     * Halaman finish setelah Midtrans redirect balik.
     * Cek status ke Midtrans API langsung (fallback dari webhook).
     */
    public function finish(Request $request)
    {
        $orderId = $request->get('order_id');
        $transactionStatus = $request->get('transaction_status');

        $donasi = Donasi::with('kampanye')->where('midtrans_order_id', $orderId)->first();

        if (! $donasi) {
            return redirect()->route('dashboard');
        }

        // Jika masih "menunggu", cek status dari redirect param atau Midtrans API
        if ($donasi->status_pembayaran === 'menunggu') {
            if (in_array($transactionStatus, ['settlement', 'capture'], true)) {
                $this->prosesStatusBerhasil($donasi, 'berhasil');
                $donasi->refresh();
            } else {
                try {
                    $midtrans = new MidtransService;
                    $statusBaru = $midtrans->checkTransactionStatus($orderId);

                    if ($statusBaru !== 'menunggu') {
                        $this->prosesStatusBerhasil($donasi, $statusBaru);
                    }

                    $donasi->refresh();
                } catch (\Exception $e) {
                    Log::warning('Midtrans status check error on finish: '.$e->getMessage());
                }
            }
        }

        if ($donasi->status_pembayaran === 'berhasil') {
            return redirect()->route('kampanye.show', $donasi->kampanye_id)
                ->with('donasi_berhasil', true)
                ->with('donasi_jumlah', $donasi->jumlah_donasi)
                ->with('donasi_metode', $donasi->metode_pembayaran)
                ->with('donasi_anonim', $donasi->anonim);
        }

        if ($donasi->isExpired()) {
            $donasi->update(['status_pembayaran' => 'gagal']);
        }

        if ($donasi->status_pembayaran === 'gagal') {
            return redirect()->route('kampanye.show', $donasi->kampanye_id)
                ->with('error', __('Batas waktu pembayaran 24 jam telah berakhir. Status donasi berubah menjadi gagal.'));
        }

        // Jika masih menunggu, kembali ke halaman payment
        return redirect()->route('donasi.payment', $donasi->id)
            ->with('info', __('Pembayaran belum dikonfirmasi. Silakan selesaikan pembayaran.'));
    }

    /**
     * Webhook Midtrans payment notification.
     */
    public function notification(Request $request)
    {
        try {
            $midtrans = new MidtransService;

            if ($request->filled('order_id')) {
                $orderId = (string) $request->input('order_id');
                $transactionStatus = (string) $request->input('transaction_status', 'pending');
                $fraudStatus = (string) $request->input('fraud_status', 'accept');
            } else {
                $notification = $midtrans->parseNotification();
                $orderId = (string) $notification->order_id;
                $transactionStatus = (string) $notification->transaction_status;
                $fraudStatus = (string) ($notification->fraud_status ?? 'accept');
            }

            $donasi = Donasi::with('kampanye')->where('midtrans_order_id', $orderId)->firstOrFail();
            $statusBaru = $midtrans->resolveStatus($transactionStatus, $fraudStatus);

            if ($donasi->status_pembayaran === $statusBaru) {
                return response()->json(['status' => 'ok (no change)']);
            }

            $this->prosesStatusBerhasil($donasi, $statusBaru);

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            Log::error('Midtrans notification error: '.$e->getMessage());

            return response()->json(['error' => 'Internal error'], 500);
        }
    }

    /**
     * Proses update status donasi dan efek sampingnya (komentar, dana kampanye).
     */
    private function prosesStatusBerhasil(Donasi $donasi, string $statusBaru): void
    {
        DB::transaction(function () use ($donasi, $statusBaru) {
            $lockedDonasi = Donasi::whereKey($donasi->id)->lockForUpdate()->first();

            if (! $lockedDonasi || $lockedDonasi->status_pembayaran === $statusBaru) {
                return;
            }

            $lockedDonasi->update(['status_pembayaran' => $statusBaru]);

            if ($statusBaru === 'berhasil') {
                // Simpan komentar jika ada pesan
                $pesan = trim($lockedDonasi->pesan ?? '');
                if ($pesan !== '') {
                    Komentar::firstOrCreate(
                        ['donasi_id' => $lockedDonasi->id],
                        [
                            'user_id' => $lockedDonasi->user_id,
                            'kampanye_id' => $lockedDonasi->kampanye_id,
                            'pesan' => $pesan,
                            'anonim' => $lockedDonasi->anonim,
                        ]
                    );
                }

                // Update total dana kampanye
                $kampanye = $lockedDonasi->kampanye;
                $kampanye->increment('dana_terkumpul', $lockedDonasi->jumlah_donasi);
                $kampanye->refresh();

                if ($kampanye->dana_terkumpul >= $kampanye->target_dana) {
                    $kampanye->update(['status' => 'selesai']);
                }
            }
        });
    }

    public function history(Request $request)
    {
        $user = auth()->user();

        Donasi::expireOverdue($user->id);

        $roleLabel = match ($user->role) {
            'admin' => __('Administrator'),
            'penggalang' => __('Penggalang Dana'),
            default => __('Relawan Kemanusiaan'),
        };

        $query = Donasi::with('kampanye')
            ->where('user_id', $user->id);

        // filter pencarian nama kampanye
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->whereHas('kampanye', function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%");
            });
        }

        // filter status
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_pembayaran', $request->status);
        }

        $donasis = $query->latest()->paginate(5)->withQueryString();
        $totalDana = Donasi::where('user_id', $user->id)->where('status_pembayaran', 'berhasil')->sum('jumlah_donasi');
        $totalKampanye = Donasi::where('user_id', $user->id)->where('status_pembayaran', 'berhasil')->distinct('kampanye_id')->count('kampanye_id');

        return response()
            ->view('donasi.history', compact('donasis', 'totalDana', 'totalKampanye', 'user', 'roleLabel'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function downloadLaporan(): StreamedResponse
    {
        $donasis = Donasi::with('kampanye')
            ->where('user_id', auth()->id())
            ->where('status_pembayaran', 'berhasil')
            ->latest()
            ->get();

        $filename = 'riwayat-donasi-'.now()->format('Ymd').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($donasis) {
            $handle = fopen('php://output', 'w');

            // BOM untuk Excel agar baca UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            // header kolom
            fputcsv($handle, [
                __('Tanggal'),
                __('Nama Campaign'),
                __('Nominal (Rp)'),
                __('Metode Pembayaran'),
                __('Status'),
            ]);

            foreach ($donasis as $d) {
                fputcsv($handle, [
                    $d->created_at->format('d M Y'),
                    $d->kampanye->judul ?? '-',
                    $d->jumlah_donasi,
                    $d->metode_pembayaran,
                    strtoupper($d->status_pembayaran),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create($kampanye)
    {
        $kampanye = Kampanye::findOrFail($kampanye);

        if ($kampanye->isSelesai()) {
            return back()
                ->with('error', __('Kampanye ini sudah selesai dan tidak menerima donasi lagi.'));
        }

        return response()
            ->view('donasi.create', compact('kampanye'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
