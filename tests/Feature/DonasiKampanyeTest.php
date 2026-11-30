<?php

use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\Komentar;
use App\Models\User;

test('donasi menandai kampanye selesai saat target tercapai', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create([
        'target_dana' => 1_000_000,
        'dana_terkumpul' => 950_000,
    ]);

    $response = $this->actingAs($donor)->post(route('donasi.store'), [
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 100_000,
        'metode_pembayaran' => 'QRIS',
    ]);

    $donasi = Donasi::latest()->first();
    $response->assertRedirect(route('donasi.payment', $donasi->id));

    // Simulasikan pembayaran sukses dari Midtrans
    $this->postJson(route('midtrans.notification'), [
        'order_id' => $donasi->midtrans_order_id,
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
    ])->assertOk();

    $kampanye->refresh();
    expect($kampanye->status)->toBe('selesai');
    expect((int) $kampanye->dana_terkumpul)->toBe(1_050_000);
});

test('donasi ditolak untuk kampanye yang sudah selesai', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->selesai()->create();

    $response = $this->actingAs($donor)->post(route('donasi.store'), [
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 100_000,
        'metode_pembayaran' => 'QRIS',
    ]);

    $response->assertSessionHas('error');
    $this->assertDatabaseCount('donasis', 0);
    expect($kampanye->fresh()->status)->toBe('selesai');
});

test('halaman donasi diblokir untuk kampanye yang sudah selesai', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->selesai()->create();

    $response = $this->actingAs($donor)->get(route('donasi.create', $kampanye->id));

    $response->assertSessionHas('error');
});

test('halaman detail kampanye yang selesai tetap bisa diakses', function () {
    $kampanye = Kampanye::factory()->selesai()->create();

    $response = $this->get(route('kampanye.show', $kampanye->id));

    $response->assertOk()
        ->assertSee('Kampanye Selesai');
});

test('daftar kampanye menampilkan kampanye yang sudah selesai dan filter status berfungsi', function () {
    Kampanye::factory()->create(['judul' => 'Kampanye Aktif Uji']);
    Kampanye::factory()->selesai()->create(['judul' => 'Kampanye Selesai Uji']);

    $response = $this->get(route('kampanye.index'));
    $response->assertOk()
        ->assertSee('Kampanye Aktif Uji')
        ->assertSee('Kampanye Selesai Uji');

    $filtered = $this->get(route('kampanye.index', ['status' => 'Selesai']));
    $filtered->assertOk()
        ->assertSee('Kampanye Selesai Uji')
        ->assertDontSee('Kampanye Aktif Uji');
});

test('komentar menampilkan jumlah donasi dari user yang berkomentar', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create();

    $donasi = Donasi::factory()->create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 50_000,
    ]);

    Komentar::create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'donasi_id' => $donasi->id,
        'pesan' => 'Semoga lekas pulih!',
        'anonim' => false,
    ]);

    $response = $this->get(route('kampanye.show', $kampanye->id));

    $response->assertOk()
        ->assertSee('Berdonasi Rp 50.000');
});

test('dua donasi berbeda menampilkan nominal donasi masing-masing, bukan totalnya', function () {
    $donor = User::factory()->create(['name' => 'Salma']);
    $kampanye = Kampanye::factory()->create();

    $donasiPertama = Donasi::factory()->create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 5_000_000,
    ]);

    Komentar::create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'donasi_id' => $donasiPertama->id,
        'pesan' => 'Donasi pertama.',
        'anonim' => false,
    ]);

    $donasiKedua = Donasi::factory()->create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 2_000_000,
    ]);

    Komentar::create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'donasi_id' => $donasiKedua->id,
        'pesan' => 'Donasi kedua.',
        'anonim' => true,
    ]);

    $response = $this->get(route('kampanye.show', $kampanye->id));

    $response->assertOk()
        ->assertSee('Berdonasi Rp 5.000.000')
        ->assertSee('Berdonasi Rp 2.000.000')
        ->assertDontSee('Berdonasi Rp 7.000.000');
});

test('komentar anonim menampilkan jumlah donasi dengan nama yang dimasking', function () {
    $donor = User::factory()->create(['name' => 'Salma']);
    $kampanye = Kampanye::factory()->create();

    $donasi = Donasi::factory()->create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 50_000,
    ]);

    Komentar::create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'donasi_id' => $donasi->id,
        'pesan' => 'Doa terbaik untuk kalian.',
        'anonim' => true,
    ]);

    $response = $this->get(route('kampanye.show', $kampanye->id));

    $response->assertOk()
        ->assertSee('Berdonasi Rp 50.000')
        ->assertSee('S****')
        ->assertDontSee('Salma')
        ->assertDontSee('Anonymous');
});

test('donasi tanpa komentar tidak memunculkan komentar kosong', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create();

    $this->actingAs($donor)->post(route('donasi.store'), [
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 100_000,
        'metode_pembayaran' => 'QRIS',
        'pesan' => '   ',
    ]);

    $donasi = Donasi::latest()->first();

    // Simulasikan pembayaran sukses dari Midtrans
    $this->postJson(route('midtrans.notification'), [
        'order_id' => $donasi->midtrans_order_id,
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
    ])->assertOk();

    $this->assertDatabaseCount('komentars', 0);
    expect((int) $kampanye->fresh()->dana_terkumpul)->toBe(100_000);
});

test('simulasi sukses sandbox dapat memproses donasi berhasil untuk demo', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['target_dana' => 500_000]);

    $this->actingAs($donor)->post(route('donasi.store'), [
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 50_000,
        'metode_pembayaran' => 'BCA Virtual Account',
        'pesan' => 'Semangat selalu!',
    ]);

    $donasi = Donasi::latest()->first();
    expect($donasi->status_pembayaran)->toBe('menunggu');

    $response = $this->actingAs($donor)->post(route('donasi.simulate-success', $donasi->id));
    $response->assertRedirect(route('kampanye.show', $kampanye->id));

    $donasi->refresh();
    expect($donasi->status_pembayaran)->toBe('berhasil');
    expect((int) $kampanye->fresh()->dana_terkumpul)->toBe(50_000);
    $this->assertDatabaseHas('komentars', ['donasi_id' => $donasi->id, 'pesan' => 'Semangat selalu!']);
});

test('route donasi finish memproses callback dari snap tanpa 404', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['target_dana' => 500_000]);

    $this->actingAs($donor)->post(route('donasi.store'), [
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 50_000,
        'metode_pembayaran' => 'BCA Virtual Account',
        'pesan' => 'Doa dari kami',
    ]);

    $donasi = Donasi::latest()->first();

    $response = $this->actingAs($donor)->get(route('donasi.finish', [
        'order_id' => $donasi->midtrans_order_id,
        'transaction_status' => 'settlement',
    ]));

    $response->assertRedirect(route('kampanye.show', $kampanye->id));
    $response->assertSessionHas('donasi_berhasil', true);

    $donasi->refresh();
    expect($donasi->status_pembayaran)->toBe('berhasil');
    expect((int) $kampanye->fresh()->dana_terkumpul)->toBe(50_000);
});

test('halaman donasi menampilkan semua metode pembayaran langsung di halaman tanpa modal ganda', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create();

    $response = $this->actingAs($donor)->get(route('donasi.create', $kampanye->id));

    $response->assertOk()
        ->assertSee('BCA Virtual Account')
        ->assertSee('Mandiri Virtual Account')
        ->assertSee('BNI Virtual Account')
        ->assertSee('BRI Virtual Account')
        ->assertSee('QRIS')
        ->assertSee('GoPay')
        ->assertSee('ShopeePay')
        ->assertDontSee('Pilih Metode Lainnya →');
});

test('donasi store via ajax mengembalikan detail pembayaran va number dan payment url', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['target_dana' => 500_000]);

    $response = $this->actingAs($donor)->postJson(route('donasi.store'), [
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 50_000,
        'metode_pembayaran' => 'BCA Virtual Account',
        'pesan' => 'Doa dari kami',
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'donasi_id',
            'order_id',
            'jumlah_donasi',
            'jumlah_format',
            'metode_pembayaran',
            'va_number',
            'payment_url',
            'check_status_url',
            'simulate_url',
        ])
        ->assertJson([
            'success' => true,
            'metode_pembayaran' => 'BCA Virtual Account',
        ]);
});

test('endpoint check-status mengonfirmasi donasi dan menyiapkan flash pop up berhasil', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['target_dana' => 500_000]);

    $donasi = Donasi::factory()->create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 50_000,
        'status_pembayaran' => 'berhasil',
    ]);

    $response = $this->actingAs($donor)->getJson(route('donasi.check-status', $donasi->id));

    $response->assertOk()
        ->assertJson([
            'status' => 'berhasil',
            'redirect_url' => route('kampanye.show', $kampanye->id),
        ]);
});

test('halaman payment donasi memiliki background form donasi dan tautan kembali mengarah ke kampanye secara default', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create();

    $donasi = Donasi::factory()->create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 50_000,
        'status_pembayaran' => 'menunggu',
        'midtrans_va_number' => '99748567439099754972558',
        'metode_pembayaran' => 'BCA Virtual Account',
    ]);

    $response = $this->actingAs($donor)->get(route('donasi.payment', $donasi->id));

    $response->assertOk()
        ->assertSee('Pilih Nominal Donasi')
        ->assertSee('Metode Pembayaran')
        ->assertSee('Instruksi Pembayaran')
        ->assertSee('Cek Otomatis')
        ->assertSee('Status pembayaran dicek otomatis oleh sistem')
        ->assertDontSee('btn-cek-status')
        ->assertSee(route('kampanye.show', $kampanye->id))
        ->assertSee('Kembali ke Kampanye');
});

test('halaman payment donasi mengarahkan kembali ke riwayat donasi jika parameter from bernilai riwayat', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create();

    $donasi = Donasi::factory()->create([
        'user_id' => $donor->id,
        'kampanye_id' => $kampanye->id,
        'jumlah_donasi' => 50_000,
        'status_pembayaran' => 'menunggu',
    ]);

    $response = $this->actingAs($donor)->get(route('donasi.payment', ['donasi' => $donasi->id, 'from' => 'riwayat']));

    $response->assertOk()
        ->assertSee(route('donasi.history'))
        ->assertSee('Kembali ke Riwayat Donasi');
});

test('halaman riwayat donasi menyediakan modal instruksi pembayaran otomatis dan mendukung pop up donasi berhasil', function () {
    $donor = User::factory()->create();

    $response = $this->actingAs($donor)->get(route('donasi.history'));

    $response->assertOk()
        ->assertSee('modal-instruksi-pembayaran')
        ->assertSee('Status pembayaran dicek otomatis oleh sistem');

    // Test dengan session donasi_berhasil
    $responseWithSession = $this->actingAs($donor)
        ->withSession([
            'donasi_berhasil' => true,
            'donasi_jumlah' => 75_000,
            'donasi_metode' => 'BCA Virtual Account',
            'donasi_anonim' => false,
        ])
        ->get(route('donasi.history'));

    $responseWithSession->assertOk()
        ->assertSee('notif-sukses')
        ->assertSee('Donasi Berhasil!')
        ->assertSee('75.000');
});

test('halaman donasi memiliki modal estetik dan sweetalert untuk peringatan minimum nominal', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['status' => 'aktif']);

    $response = $this->actingAs($donor)->get(route('donasi.create', $kampanye->id));

    $response->assertOk()
        ->assertSee('modal-nominal-warning', false)
        ->assertSee('sweetalert2', false)
        ->assertSee('Nominal Belum Sesuai', false)
        ->assertSee('modal-pay-timer', false);
});

test('total donatur kampanye hanya menghitung donasi yang sudah berstatus berhasil', function () {
    $donor1 = User::factory()->create();
    $donor2 = User::factory()->create();
    $donor3 = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['status' => 'aktif']);

    // 2 donasi berhasil
    Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor1->id,
        'status_pembayaran' => 'berhasil',
    ]);
    Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor2->id,
        'status_pembayaran' => 'berhasil',
    ]);

    // 3 donasi masih menunggu pembayaran (belum bayar)
    Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor3->id,
        'status_pembayaran' => 'menunggu',
    ]);
    Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor3->id,
        'status_pembayaran' => 'menunggu',
    ]);
    Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor3->id,
        'status_pembayaran' => 'menunggu',
    ]);

    expect($kampanye->total_donatur)->toBe(2);

    $response = $this->actingAs($donor1)->get(route('kampanye.show', $kampanye->id));
    $response->assertOk();
    $response->assertSeeText('2');
    $response->assertSeeText('Donatur');
});

test('riwayat donasi menyediakan pop up modal instruksi pembayaran untuk donasi menunggu dengan cek otomatis', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['status' => 'aktif']);

    $donasi = Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor->id,
        'status_pembayaran' => 'menunggu',
        'midtrans_va_number' => '9889974861193949',
        'metode_pembayaran' => 'BNI Virtual Account',
    ]);

    $response = $this->actingAs($donor)->get(route('donasi.history'));

    $response->assertOk()
        ->assertSee('modal-instruksi-pembayaran', false)
        ->assertSee('openPaymentModal', false)
        ->assertSee('9889974861193949', false)
        ->assertSee('Status pembayaran dicek otomatis oleh sistem');
});

test('donasi menunggu yang melewati batas 24 jam otomatis berubah menjadi gagal di riwayat donasi', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['status' => 'aktif']);

    $expiredDonasi = Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor->id,
        'status_pembayaran' => 'menunggu',
        'created_at' => now()->subHours(25),
    ]);

    $activeDonasi = Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor->id,
        'status_pembayaran' => 'menunggu',
        'created_at' => now()->subHours(2),
    ]);

    $response = $this->actingAs($donor)->get(route('donasi.history'));

    $response->assertOk()
        ->assertSee('GAGAL');

    expect($expiredDonasi->fresh()->status_pembayaran)->toBe('gagal');
    expect($activeDonasi->fresh()->status_pembayaran)->toBe('menunggu');
});

test('endpoint check-status dan halaman payment mengubah donasi menunggu yang lewat 24 jam menjadi gagal', function () {
    $donor = User::factory()->create();
    $kampanye = Kampanye::factory()->create(['status' => 'aktif']);

    $expiredForCheck = Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor->id,
        'status_pembayaran' => 'menunggu',
        'midtrans_order_id' => 'BPEDULI-EXPIRED-TEST-1',
        'created_at' => now()->subHours(25),
    ]);

    $checkResponse = $this->actingAs($donor)->getJson(route('donasi.check-status', [
        'donasi' => $expiredForCheck->id,
        'from' => 'riwayat',
    ]));

    $checkResponse->assertOk()
        ->assertJson([
            'status' => 'gagal',
            'redirect_url' => route('donasi.history'),
        ]);
    expect($expiredForCheck->fresh()->status_pembayaran)->toBe('gagal');

    $expiredForPaymentPage = Donasi::factory()->create([
        'kampanye_id' => $kampanye->id,
        'user_id' => $donor->id,
        'status_pembayaran' => 'menunggu',
        'created_at' => now()->subHours(26),
    ]);

    $pageResponse = $this->actingAs($donor)->get(route('donasi.payment', $expiredForPaymentPage->id));

    $pageResponse->assertRedirect(route('kampanye.show', $kampanye->id));
    $pageResponse->assertSessionHas('error');
    expect($expiredForPaymentPage->fresh()->status_pembayaran)->toBe('gagal');
});
