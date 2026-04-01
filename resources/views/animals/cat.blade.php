@extends('layouts.app')

@section('title', 'Kucing — Animal Wiki')

@push('styles')
<style>
    :root { --accent: var(--accent-cat); }
</style>
@endpush

@section('content')

<div class="hero">
    <div>
        <span class="hero-tag" style="--accent: #D4845A;">Mamalia Peliharaan</span>
        <h1>Si <em>Manja</em><br>Berbulu Lembut</h1>
        <p class="hero-desc">
            Kucing (<em>Felis catus</em>) adalah hewan peliharaan yang telah menemani manusia selama lebih dari 10.000 tahun. Dikenal mandiri namun penuh kasih sayang di saat yang tepat.
        </p>
    </div>
    <div class="hero-emoji">🐱</div>
</div>

<div class="stats" style="--accent: #D4845A;">
    <div class="stat">
        <div class="stat-value" style="color:#D4845A;">10rb+</div>
        <div class="stat-label">Tahun Domestikasi</div>
    </div>
    <div class="stat">
        <div class="stat-value" style="color:#D4845A;">70+</div>
        <div class="stat-label">Ras Diakui</div>
    </div>
    <div class="stat">
        <div class="stat-value" style="color:#D4845A;">15–20</div>
        <div class="stat-label">Tahun Umur Rata-rata</div>
    </div>
</div>

<h2 class="section-title">📖 Tentang Kucing</h2>

<div class="cards" style="--accent: #D4845A;">

    <div class="card">
        <div class="card-header">
            <span class="card-icon">🧬</span>
            <span class="card-badge">Biologi</span>
        </div>
        <h3>Fisiologi & Indera</h3>
        <p>Kucing memiliki pendengaran yang sangat tajam, mampu mendeteksi frekuensi hingga 65.000 Hz. Matanya dilengkapi lapisan tapetum lucidum yang membuatnya bisa melihat dalam kondisi cahaya sangat rendah — 6x lebih baik dari manusia.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#D4845A;">🦴 250 tulang</span>
            <span class="fact-chip" style="--accent:#D4845A;">❤️ 120–140 BPM</span>
            <span class="fact-chip" style="--accent:#D4845A;">🌡️ 38–39°C suhu tubuh</span>
            <span class="fact-chip" style="--accent:#D4845A;">👂 32 otot telinga</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-icon">🎭</span>
            <span class="card-badge">Perilaku</span>
        </div>
        <h3>Karakter & Kebiasaan</h3>
        <p>Kucing adalah hewan nokturnal dan soliter di alam liar. Sebagai peliharaan, mereka menunjukkan afeksi dengan cara unik: menguleni (kneading), menggosokkan kepala (bunting), dan mengeluarkan suara purring yang memiliki efek menenangkan pada manusia.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#D4845A;">😴 12–16 jam tidur/hari</span>
            <span class="fact-chip" style="--accent:#D4845A;">🧹 Grooming mandiri</span>
            <span class="fact-chip" style="--accent:#D4845A;">🎯 Pemburu alami</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-icon">🏡</span>
            <span class="card-badge">Perawatan</span>
        </div>
        <h3>Tips Merawat Kucing</h3>
        <p>Kucing membutuhkan nutrisi berbasis protein hewani (obligat karnivora), air bersih selalu tersedia, kotak pasir yang rutin dibersihkan, dan stimulasi mental melalui mainan. Vaksinasi tahunan dan sterilisasi sangat dianjurkan.</p>
        <div class="facts">
            <span class="fact-chip" style="--accent:#D4845A;">💉 Vaksin rutin</span>
            <span class="fact-chip" style="--accent:#D4845A;">🥩 Diet tinggi protein</span>
            <span class="fact-chip" style="--accent:#D4845A;">🪥 Grooming berkala</span>
            <span class="fact-chip" style="--accent:#D4845A;">🎮 Stimulasi bermain</span>
        </div>
    </div>

</div>

@endsection
