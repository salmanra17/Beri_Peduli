<?php

use App\Models\Kampanye;

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response->assertRedirect(route('beranda'));
});

test('halaman beranda menampilkan nominal terkumpul dan target pada card kampanye', function () {
    Kampanye::factory()->create([
        'status' => 'aktif',
        'judul' => 'Bantuan Uji Beranda',
        'dana_terkumpul' => 2_500_000,
        'target_dana' => 10_000_000,
    ]);

    $response = $this->get(route('beranda'));

    $response->assertOk()
        ->assertSee('Bantuan Uji Beranda')
        ->assertSee('Terkumpul')
        ->assertSee('Rp 2.500.000')
        ->assertSee('Target')
        ->assertSee('Rp 10.000.000')
        ->assertDontSee('25%');
});

test('halaman tentang menampilkan hero dan poin ringkas di sisi kiri kanan', function () {
    $response = $this->get(route('tentang'));

    $response->assertOk()
        ->assertSee('Tentang BeriPeduli')
        ->assertSee('Kampanye Terverifikasi')
        ->assertSee('Pembayaran Otomatis')
        ->assertSee('Penarikan Aman')
        ->assertSee('Bukti Transparan')
        ->assertSee('Visi Kami');
});
