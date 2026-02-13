@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section with School Image Background -->
<div class="hero" style="position: relative; background-image: linear-gradient(rgba(102, 126, 234, 0.85), rgba(118, 75, 162, 0.85)), url('https://file.data.kemendikdasmen.go.id/sekolahkita/20/2054/20548800-27.jpg'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="container" style="position: relative; z-index: 2;">
        <!-- Animated Typing Title -->
        <h1 class="typing-animation" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.3); font-family: monospace; border-right: 3px solid rgba(255,255,255,0.75); white-space: nowrap; overflow: hidden; margin: 0 auto; width: fit-content;">
            EKSKUL SMK PGRI 5 JEMBER
        </h1>

        <!-- Short Tagline (Mobile Friendly) -->
        <p class="hero-tagline" style="font-size: 20px; font-weight: 600; margin-bottom: 20px; text-shadow: 1px 1px 4px rgba(0,0,0,0.3); opacity: 0; animation: fadeInUp 1s ease forwards 4s;">
            Wujudkan Potensi Terpendam, Raih Prestasi Gemilang!
        </p>

        <!-- Full Description (Hidden on Mobile) -->
        <div class="hero-description" style="max-width: 900px; margin: 0 auto 30px; line-height: 1.8; text-align: left; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); padding: 25px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.2); opacity: 0; animation: fadeInUp 1s ease forwards 4.5s;">
            <p style="margin-bottom: 15px;">
                Tahukah kamu? Di balik setiap siswa berprestasi, ada cerita tentang
                keberanian untuk mencoba hal baru, tekad untuk terus belajar, dan
                semangat untuk menjadi versi terbaik dari diri sendiri.
            </p>

            <p style="margin-bottom: 15px;">
                SMK PGRI 5 Jember menghadirkan lebih dari sekadar kegiatan ekstrakurikuler—
                kami menawarkan <strong>PERJALANAN TRANSFORMASI</strong> yang akan membentuk karaktermu,
                mengasah talentamu, dan mempersiapkanmu untuk masa depan yang cemerlang!
            </p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 10px; margin: 20px 0;">
                <div style="padding: 10px; background: rgba(255,255,255,0.15); border-radius: 8px;">
                     Bukan hanya mengikuti, tapi <strong>MENGUASAI!</strong>
                </div>
                <div style="padding: 10px; background: rgba(255,255,255,0.15); border-radius: 8px;">
                     Bukan hanya berpartisipasi, tapi <strong>BERPRESTASI!</strong>
                </div>
                <div style="padding: 10px; background: rgba(255,255,255,0.15); border-radius: 8px;">
                     Bukan hanya belajar, tapi <strong>BERKEMBANG!</strong>
                </div>
            </div>

            <p style="margin-bottom: 15px;">
                Bergabunglah dengan ribuan siswa yang telah menemukan passion mereka,
                meraih medali emas di berbagai kompetisi, dan membangun kenangan tak
                terlupakan bersama teman-teman seperjuangan.
            </p>

            <div style="text-align: center; margin-top: 20px; padding: 20px; background: rgba(255,255,255,0.2); border-radius: 10px;">
                <p style="font-size: 18px; font-weight: 700; margin: 0;">
                    Ini bukan tentang mengisi waktu luang.<br>
                    Ini tentang <span style="color: #FFD700;">MENEMUKAN SIAPA KAMU SEBENARNYA.</span><br>
                    Ini tentang <span style="color: #FFD700;">MEMBANGUN MASA DEPANMU, HARI INI!</span>
                </p>
            </div>
        </div>

        @guest
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; opacity: 0; animation: fadeInUp 1s ease forwards 5s;">
            <a href="{{ route('register') }}" class="btn btn-primary animate-pulse" style="font-size: 18px; padding: 15px 40px; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
                🚀 Daftar Sekarang
            </a>
            <a href="#daftar-ekskul" class="btn btn-white" style="font-size: 18px; padding: 15px 40px; background: white; color: #667eea; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
                📚 Lihat Ekstrakurikuler
            </a>
        </div>
        @else
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; opacity: 0; animation: fadeInUp 1s ease forwards 5s;">
            <a href="{{ route('dashboard') }}" class="btn btn-white" style="font-size: 18px; padding: 15px 40px; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
                📊 Dashboard Saya
            </a>
            <a href="#daftar-ekskul" class="btn btn-primary" style="font-size: 18px; padding: 15px 40px; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
                📚 Lihat Ekstrakurikuler
            </a>
        </div>
        @endguest
    </div>

    <!-- Decorative Overlay -->
    <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 100px; background: linear-gradient(to top, rgba(245,245,245,1), rgba(245,245,245,0));"></div>
</div>

<!-- Stats Section -->
<div class="container" style="margin-top: -50px; position: relative; z-index: 3;">
    <div class="dashboard-stats" style="box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h3 style="color: rgba(255,255,255,0.9);">Total Ekstrakurikuler</h3>
            <p>{{ \App\Models\Ekstrakurikuler::count() }}+</p>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <h3 style="color: rgba(255,255,255,0.9);">Siswa Aktif</h3>
            <p>1000+</p>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <h3 style="color: rgba(255,255,255,0.9);">Prestasi Diraih</h3>
            <p>50+</p>
        </div>
    </div>
</div>

<!-- Ekstrakurikuler List -->
<div class="container" id="daftar-ekskul">
    <div class="section-header">
        <h2 class="section-title">Daftar Ekstrakurikuler</h2>
        <p style="text-align: center; color: #718096; max-width: 600px; margin: 10px auto 0;">
            Temukan ekstrakurikuler yang sesuai dengan minat dan bakatmu.
            Kembangkan potensimu bersama kami!
        </p>
    </div>

    <div class="card-grid">
        @forelse($ekstrakurikulers as $ekskul)
        <div class="card">
            @if($ekskul->gambar)
            <img src="{{ asset('storage/' . $ekskul->gambar) }}" alt="{{ $ekskul->nama }}" class="card-image">
            @else
            <div class="card-image-placeholder">
                {{ substr($ekskul->nama, 0, 1) }}
            </div>
            @endif

            <div class="card-body">
                <h3 class="card-title">{{ $ekskul->nama }}</h3>
                <p class="card-text">{{ $ekskul->deskripsi }}</p>

                <div style="margin: 15px 0;">
                    <div class="card-info"><strong>Pembina:</strong> {{ $ekskul->pembina }}</div>
                    <div class="card-info"><strong>Jadwal:</strong> {{ $ekskul->jadwal }}</div>
                    <div class="card-info"><strong>Kuota:</strong> {{ $ekskul->sisaTempat() }}/{{ $ekskul->kuota }} tersisa</div>
                </div>

                <a href="{{ route('ekstrakurikuler.show', $ekskul->id) }}" class="btn btn-primary btn-block">
                    Lihat Detail
                </a>
            </div>
        </div>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 60px 0;">
            <p style="font-size: 18px; color: #718096;">Belum ada ekstrakurikuler tersedia.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4 text-center">
        {{ $ekstrakurikulers->links() }}
    </div>
</div>

<!-- Typing Animation CSS & JS -->
<style>
@keyframes typing {
    from { width: 0; }
    to { width: 100%; }
}

@keyframes blink-caret {
    from, to { border-color: transparent; }
    50% { border-color: rgba(255,255,255,0.75); }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.typing-animation {
    animation:
        typing 1.5s steps(24, end),
        blink-caret 0.75s step-end infinite;
}

/* Remove cursor after typing completes */
@keyframes removeCursor {
    to { border-right: none; }
}

.typing-animation {
    animation:
        typing 3.5s steps(24, end),
        blink-caret 0.75s step-end infinite,
        removeCursor 0s 4s forwards;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .typing-animation {
        font-size: 24px !important;
        white-space: normal !important;
        border-right: none !important;
        animation: fadeInUp 1s ease forwards !important;
    }

    .hero-description {
        display: none;
    }
}
</style>

@endsection
