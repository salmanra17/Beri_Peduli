<?php

use App\Models\Kampanye;
use Illuminate\Support\Facades\Http;

test('kampanye tetap tersimpan walau API Gemini tidak dapat dijangkau', function () {
    Http::preventStrayRequests();
    config(['services.gemini.api_key' => 'test-key']);
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::failedConnection(),
    ]);

    $kampanye = Kampanye::factory()->create(['judul' => 'GUNUNG ARJUNA']);

    expect($kampanye->exists)->toBeTrue();
    expect($kampanye->fresh()->judul_en)->toBeNull();
});

test('kampanye diterjemahkan saat API Gemini berhasil', function () {
    Http::preventStrayRequests();
    config(['services.gemini.api_key' => 'test-key']);
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                ['content' => ['parts' => [['text' => 'MOUNT ARJUNA']]]],
            ],
        ]),
    ]);

    $kampanye = Kampanye::factory()->create(['judul' => 'Gunung Arjuna']);

    expect($kampanye->fresh()->judul_en)->toBe('MOUNT ARJUNA');
});

test('kampanye tidak menerjemahkan teks yang kosong', function () {
    Http::preventStrayRequests();
    config(['services.gemini.api_key' => 'test-key']);

    $kampanye = Kampanye::factory()->create(['judul' => '', 'deskripsi' => '']);

    expect($kampanye->fresh()->judul_en)->toBeNull();
    expect($kampanye->fresh()->deskripsi_en)->toBeNull();
});
