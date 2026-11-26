@extends('layouts.app')

@section('title', 'SI-GYM | Fitness untuk Semua')

@section('content')
<div class="home-page">
    <header class="home-header">
        <a class="home-brand" href="{{ route('home') }}" aria-label="SI-GYM, Beranda">
            <span class="home-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 40 40" fill="none">
                    <path d="M7 15v10M12 11v18M17 16v8M23 16v8M28 11v18M33 15v10M12 20h16" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="home-brand-name">SI-<strong>GYM</strong></span>
        </a>

        <nav class="home-nav" aria-label="Navigasi utama">
            <a class="home-nav-active" href="#beranda" aria-current="page">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                Beranda
            </a>
            <a href="#layanan">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 9v6m4-9v12m8-12v12m4-9v6M8 12h8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                Fasilitas
            </a>
            <a href="#tentang">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm12 10v-2a4 4 0 0 0-3-3.87m-1-11.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Tentang Kami
            </a>
            <a href="#membership">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m2 8 4 4 6-8 6 8 4-4-2 12H4L2 8Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M4 16h16" stroke="currentColor" stroke-width="2"/></svg>
                Membership
            </a>
            <a href="#kontak">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm0 2 8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                Kontak
            </a>
        </nav>

        <div class="home-header-actions">
            <a class="home-login-link" href="{{ route('login') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0m8-10a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Login
            </a>
            <a class="home-button home-button-primary home-button-small" href="{{ route('register') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10-2v6m-3-3h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Daftar
            </a>
        </div>
    </header>

    <section id="beranda" class="home-hero">
        <div class="home-hero-visual" style="--home-hero-image: url('{{ asset('images/sigym-reference.png') }}')" role="img" aria-label="Pelatih mendampingi latihan kebugaran di SI-GYM"></div>
        <div class="home-hero-copy">
            <p class="home-eyebrow"><span aria-hidden="true">🔥</span> Fitness • Healthy Life • Better You</p>
            <h1>Mulai perjalanan<br>fitness Anda<br><span>bersama SI-GYM.</span></h1>
            <p class="home-hero-description">
                Wujudkan target kebugaran dengan pilihan paket gym dan pengelolaan membership yang lebih praktis dalam satu tempat.
            </p>
            <div class="home-hero-actions">
                <a class="home-button home-button-primary" href="{{ route('register') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 9v6m4-9v12m10-12v12m4-9v6M7 12h10" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                    Daftar Sekarang
                    <span class="home-button-arrow" aria-hidden="true">→</span>
                </a>
                <a class="home-button home-button-secondary" href="#layanan">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5a1 1 0 0 1 1.5-.86l9 5.5a1 1 0 0 1 0 1.72l-9 5.5A1 1 0 0 1 8 16.5v-11Z"/></svg>
                    Jelajahi Layanan
                </a>
            </div>
        </div>
        <div class="home-hero-award">
            <span class="home-award-icon" aria-hidden="true">🏆</span>
            <span>Lebih Sehat<br><strong>Lebih Kuat</strong></span>
        </div>
        <div class="home-feature-bar" aria-label="Keunggulan SI-GYM">
            <article class="home-feature">
                <span class="home-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M3 9v6m4-9v12m10-12v12m4-9v6M7 12h10" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                </span>
                <span><strong>Fasilitas Lengkap</strong><small>Alat modern &amp; nyaman</small></span>
            </article>
            <article class="home-feature">
                <span class="home-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm12 10v-2a4 4 0 0 0-3-3.87m-1-11.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <span><strong>Trainer Profesional</strong><small>Pendamping latihan terbaik</small></span>
            </article>
            <article class="home-feature">
                <span class="home-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m20 13-7 7a2 2 0 0 1-3 0l-6-6a2 2 0 0 1 0-3l7-7h7a2 2 0 0 1 2 2v7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><circle cx="16" cy="8" r="1.5" fill="currentColor"/></svg>
                </span>
                <span><strong>Harga Terjangkau</strong><small>Untuk semua kalangan</small></span>
            </article>
            <article class="home-feature">
                <span class="home-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="2"/></svg>
                </span>
                <span><strong>Lokasi Strategis</strong><small>Mudah dijangkau</small></span>
            </article>
        </div>
        <svg class="home-hero-waves" viewBox="0 0 1440 150" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#123dba" d="M0 70c170 22 230 96 425 79 183-16 238-94 430-85 208 10 305 105 585 44v42H0V70Z"/>
            <path fill="#0869f5" d="M0 91c174 18 257 98 456 72 181-24 247-90 433-73 207 18 338 91 551 45v35H0V91Z"/>
            <path fill="#062b84" d="M0 117c180 13 281 58 463 35 191-24 269-76 451-59 214 20 326 70 526 40v27H0v-43Z"/>
            <path fill="#ffffff" d="M0 126c206 8 298 47 496 20 188-25 256-59 426-47 194 14 330 55 518 26v25H0v-24Z"/>
        </svg>
    </section>

    <section id="layanan" class="home-services px-6 py-16 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="home-section-heading">
                <p class="home-eyebrow">FASILITAS SI-GYM</p>
                <h2>Ruang dan peralatan untuk mendukung latihan Anda.</h2>
                <p>Kenali fasilitas gym yang tersedia untuk membantu Anda berlatih dengan nyaman.</p>
            </div>

            <div class="home-facility-grid">
                @forelse($gymFacilities as $facility)
                    <article class="home-facility-card">
                        <span class="home-facility-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 9v6m4-9v12m10-12v12m4-9v6M7 12h10" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                        </span>
                        <h3>{{ $facility }}</h3>
                        <p>Fasilitas latihan SI-GYM</p>
                    </article>
                @empty
                    <p class="home-empty-state">Informasi fasilitas belum tersedia. Silakan hubungi SI-GYM untuk keterangan lebih lanjut.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="tentang" class="home-about px-6 py-16 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="home-section-heading">
                <p class="home-eyebrow">TENTANG KAMI</p>
                <h2>{{ $gymName }} mendukung perjalanan hidup sehat Anda.</h2>
                <p>Profil, visi, dan misi kami menjadi dasar untuk menghadirkan pengalaman latihan yang nyaman dan mudah diakses.</p>
            </div>
            <div class="home-about-grid">
                <article class="home-about-card">
                    <span class="home-about-label">PROFIL</span>
                    <h3>Tentang {{ $gymName }}</h3>
                    <p>{{ $gymName }} adalah pusat kebugaran yang menyediakan lingkungan latihan dan pilihan membership untuk membantu masyarakat menjaga kebugaran.</p>
                </article>
                <article class="home-about-card">
                    <span class="home-about-label">VISI</span>
                    <h3>Menjadi ruang untuk hidup lebih sehat</h3>
                    <p>Menjadi pusat kebugaran yang mendorong lebih banyak orang menjalani gaya hidup aktif dan sehat.</p>
                </article>
                <article class="home-about-card">
                    <span class="home-about-label">MISI</span>
                    <h3>Mendampingi setiap langkah</h3>
                    <p>Menyediakan fasilitas latihan yang nyaman, pilihan membership yang jelas, dan dukungan untuk perjalanan kebugaran setiap anggota.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="membership" class="home-membership px-6 py-16 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="home-section-heading">
                <p class="home-eyebrow">MEMBERSHIP</p>
                <h2>Pilih paket yang sesuai dengan tujuan latihan Anda.</h2>
                <p>Harga dan durasi paket mengikuti informasi terbaru yang tersedia di SI-GYM.</p>
            </div>
            <div class="home-package-grid">
                @forelse($packages as $package)
                    <article class="home-package-card">
                        @if($package->category)
                            <span class="home-package-category">{{ $package->category }}</span>
                        @endif
                        <h3>{{ $package->name }}</h3>
                        <p class="home-package-duration">{{ $package->duration }} bulan</p>
                        <p class="home-package-price">Rp{{ number_format((float) $package->price, 0, ',', '.') }}</p>
                        <p class="home-package-description">{{ $package->description ?: 'Akses fasilitas gym sesuai periode membership.' }}</p>
                        <a class="home-button home-button-primary" href="{{ route('register') }}" aria-label="Daftar paket {{ $package->name }}">Daftar Paket</a>
                    </article>
                @empty
                    <p class="home-empty-state">Paket membership belum tersedia. Silakan hubungi SI-GYM untuk informasi pendaftaran.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="kontak" class="home-contact px-6 py-16 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="home-section-heading">
                <p class="home-eyebrow">KONTAK</p>
                <h2>Temukan dan hubungi {{ $gymName }}.</h2>
                <p>Hubungi kami atau lihat lokasi gym untuk merencanakan kunjungan Anda.</p>
            </div>
            <div class="home-contact-grid">
                <article class="home-contact-card">
                    <span class="home-contact-icon" aria-hidden="true">⌖</span>
                    <div>
                        <h3>Alamat</h3>
                        <p>{{ $gymAddress !== '' ? $gymAddress : 'Alamat gym belum tersedia.' }}</p>
                        @if($gymAddress !== '')
                            <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($gymAddress) }}" target="_blank" rel="noopener noreferrer">Lihat lokasi di peta <span aria-hidden="true">→</span></a>
                        @endif
                    </div>
                </article>
                <article class="home-contact-card">
                    <span class="home-contact-icon" aria-hidden="true">☎</span>
                    <div>
                        <h3>WhatsApp</h3>
                        @if($gymPhone !== '')
                            <p>{{ $gymPhone }}</p>
                        @else
                            <p>Nomor WhatsApp belum tersedia.</p>
                        @endif
                        @if($whatsappNumber !== '')
                            <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer">Hubungi melalui WhatsApp <span aria-hidden="true">→</span></a>
                        @endif
                    </div>
                </article>
                <article class="home-contact-card">
                    <span class="home-contact-icon" aria-hidden="true">◷</span>
                    <div>
                        <h3>Jam Operasional</h3>
                        <p>{{ $gymHours !== '' ? $gymHours : 'Informasi jam operasional belum tersedia.' }}</p>
                        @if($gymEmail !== '')
                            <a href="mailto:{{ $gymEmail }}">{{ $gymEmail }}</a>
                        @endif
                    </div>
                </article>
            </div>
        </div>
    </section>

    <footer class="home-footer">
        <a class="home-brand home-footer-brand" href="{{ route('home') }}">
            <span class="home-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 40 40" fill="none">
                    <path d="M7 15v10M12 11v18M17 16v8M23 16v8M28 11v18M33 15v10M12 20h16" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="home-brand-name">SI-<strong>GYM</strong></span>
        </a>
        <p>SI-GYM – Fitness &amp; Membership Management</p>
        <a href="{{ route('login') }}">Masuk ke akun <span aria-hidden="true">→</span></a>
    </footer>
</div>
@endsection
