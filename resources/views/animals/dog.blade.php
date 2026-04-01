@extends('layouts.app')

@section('title', 'Anjing — Animal Wiki')

@push('styles')
<style>
    :root { --accent: var(--accent-dog); }
</style>
@endpush

@section('content')

<div class="hero">
    <div>
        <span class="hero-tag" style="--accent: #5A7DB4;">Sahabat Setia</span>
        <h1>Sang <em>Penjaga</em><br>Berhati Emas</h1>
        <p class="hero-desc">
            Anjing (<em>Canis lupus familiaris</em>) adalah hewan pertama yang didomestikasi manusia, lebih dari 15.000 tahun lalu. Dijuluki "sahabat terbaik manusia" bukan tanpa alasan.
        </p>
    </div>
    <div class="hero-emoji">🐶</div>
</div>

<div class="stats" style="--accent: #5A7DB4;">
    <div class="stat">
        <div class="stat-value" style="color:#5A7DB4;">15rb+</div>
        <div class="stat-label">Tahun Domestikasi</div>
    </div>
    <div class="stat">
        <div class="stat-value" style="color:#5A7DB4;">340+</div>
        <div class="stat-label">Ras Resmi FCI</div>
    </div>
    <div class="stat">
        <div class="stat-value" style="color:#5A7DB4;">10–13</div>
        <div class="stat-label">Tahun Umur Rata-rata</div>
    </div>
</div>

<h2 class="section-title">📖 Tentang Anjing</h2>

<div class="cards" style="--accent: #5A7DB4;">

    <div class="card">
        <div class="card-header">
            <span class="card-icon">👃</span>
            <span class="card-badge">Biologi</span>
        </div>
        <h3>Kemampuan Penciuman Luar Biasa</h3>
        <p>Hidung anjing memiliki lebih dari 300 juta reseptor penciuman — bandingkan dengan manusia yang hanya punya 6 juta. Kemampuan ini membuat anjing digunakan sebagai pelacak, pendeteksi bom, narkoba, bahkan sel kanker dengan akurasi 97%.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#5A7DB4;">👁️ Buta warna sebagian</span>
            <span class="fact-chip" style="--accent:#5A7DB4;">👂 Dengar 65.000 Hz</span>
            <span class="fact-chip" style="--accent:#5A7DB4;">🦷 42 gigi permanen</span>
            <span class="fact-chip" style="--accent:#5A7DB4;">❤️ 60–140 BPM</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-icon">🤝</span>
            <span class="card-badge">Sosial</span>
        </div>
        <h3>Makhluk Sosial & Empati</h3>
        <p>Anjing adalah hewan kawanan yang sangat terhubung secara emosional dengan manusia. Mereka mampu membaca ekspresi wajah, nada suara, dan bahasa tubuh kita. Penelitian membuktikan bahwa anjing merasakan empati — mereka mendekati orang yang sedang menangis.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#5A7DB4;">💬 Memahami 150+ kata</span>
            <span class="fact-chip" style="--accent:#5A7DB4;">😊 Membaca emosi manusia</span>
            <span class="fact-chip" style="--accent:#5A7DB4;">🐾 Hewan kawanan</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-icon">🏃</span>
            <span class="card-badge">Perawatan</span>
        </div>
        <h3>Kebutuhan Hidup Anjing</h3>
        <p>Anjing memerlukan aktivitas fisik harian yang cukup, sosialisasi dengan manusia dan hewan lain, serta pelatihan dasar sejak dini. Nutrisi seimbang antara protein, lemak, dan karbohidrat penting untuk pertumbuhan dan vitalitasnya.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#5A7DB4;">🚶 Jalan kaki rutin</span>
            <span class="fact-chip" style="--accent:#5A7DB4;">💉 Vaksin & antiparasit</span>
            <span class="fact-chip" style="--accent:#5A7DB4;">🛁 Mandi berkala</span>
            <span class="fact-chip" style="--accent:#5A7DB4;">🎓 Pelatihan dasar</span>
        </div>
    </div>

</div>

@endsection
