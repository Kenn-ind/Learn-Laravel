@extends('layouts.app')

@section('title', 'Burung — Animal Wiki')

@push('styles')
<style>
    :root { --accent: var(--accent-bird); }
</style>
@endpush

@section('content')

<div class="hero">
    <div>
        <span class="hero-tag" style="--accent: #6BAD7A;">Penghuni Langit</span>
        <h1>Si <em>Melodi</em><br>Bersayap Indah</h1>
        <p class="hero-desc">
            Burung (kelas <em>Aves</em>) adalah kelompok vertebrata dengan lebih dari 10.000 spesies yang menghuni seluruh penjuru bumi — dari kutub hingga hutan tropis yang lebat.
        </p>
    </div>
    <div class="hero-emoji">🦜</div>
</div>

<div class="stats" style="--accent: #6BAD7A;">
    <div class="stat">
        <div class="stat-value" style="color:#6BAD7A;">10rb+</div>
        <div class="stat-label">Spesies di Dunia</div>
    </div>
    <div class="stat">
        <div class="stat-value" style="color:#6BAD7A;">1.700+</div>
        <div class="stat-label">Spesies di Indonesia</div>
    </div>
    <div class="stat">
        <div class="stat-value" style="color:#6BAD7A;">150 jt</div>
        <div class="stat-label">Tahun Evolusi (Dinosaurus)</div>
    </div>
</div>

<h2 class="section-title">📖 Tentang Burung</h2>

<div class="cards" style="--accent: #6BAD7A;">

    <div class="card">
        <div class="card-header">
            <span class="card-icon">✈️</span>
            <span class="card-badge">Biologi</span>
        </div>
        <h3>Adaptasi untuk Terbang</h3>
        <p>Tubuh burung adalah mahakarya evolusi: tulang berongga untuk meringankan berat badan, paru-paru dengan kantung udara yang sangat efisien, dan bulu yang memberikan insulasi sekaligus aerodinamika. Beberapa spesies seperti elang dapat mencapai kecepatan 240 km/jam saat menukik.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#6BAD7A;">🦴 Tulang berongga</span>
            <span class="fact-chip" style="--accent:#6BAD7A;">♨️ Suhu tubuh 40–42°C</span>
            <span class="fact-chip" style="--accent:#6BAD7A;">👁️ Melihat UV</span>
            <span class="fact-chip" style="--accent:#6BAD7A;">💨 Paru-paru super efisien</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-icon">🎵</span>
            <span class="card-badge">Komunikasi</span>
        </div>
        <h3>Kicauan & Kecerdasan</h3>
        <p>Burung berkomunikasi melalui kicauan yang kompleks — beberapa spesies seperti beo dan kakatua mampu menirukan suara manusia dengan sangat presisi. Gagak dan burung kakaktua tercatat memiliki kemampuan memecahkan masalah setara primata, menggunakan alat dan merencanakan ke depan.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#6BAD7A;">🗣️ Meniru suara manusia</span>
            <span class="fact-chip" style="--accent:#6BAD7A;">🧠 IQ tinggi (gagak)</span>
            <span class="fact-chip" style="--accent:#6BAD7A;">🔧 Menggunakan alat</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-icon">🌿</span>
            <span class="card-badge">Perawatan</span>
        </div>
        <h3>Memelihara Burung dengan Baik</h3>
        <p>Burung peliharaan seperti kenari, lovebird, atau cockatiel membutuhkan kandang yang cukup luas untuk bergerak, pakan bergizi (biji-bijian, buah, sayuran), dan interaksi sosial yang konsisten. Sinar matahari pagi selama 30–60 menit sangat penting untuk metabolisme vitamin D.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#6BAD7A;">☀️ Sinar matahari pagi</span>
            <span class="fact-chip" style="--accent:#6BAD7A;">🌱 Diet bervariasi</span>
            <span class="fact-chip" style="--accent:#6BAD7A;">🏠 Kandang luas</span>
            <span class="fact-chip" style="--accent:#6BAD7A;">💧 Air bersih harian</span>
        </div>
    </div>

</div>

@endsection
