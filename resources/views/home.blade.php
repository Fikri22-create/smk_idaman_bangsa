@extends('templates.app')

@section('content')
@if (Session::get('success'))
<div class="alert alert success alert-dismissible fade show alert-top-right" role="alert">
    {{ Session::get('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-tabel="Close"></button>
</div>
@endif
<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6 mb-4 mb-md-0">
            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner rounded shadow-sm">
                    <div class="carousel-item active">
                        <img src="" class="d-block w-100" alt="Gambar 1">
                    </div>
                    <div class="carousel-item">
                        <img src="" class="d-block w-100" alt="Gambar 2">
                    </div>
                    <div class="carousel-item">
                        <img src="" class="d-block w-100" alt="Gambar 3">
                    </div>
                     <div class="carousel-item">
                        <img src="" class="d-block w-100" alt="Gambar 4">
                    </div>
                     <div class="carousel-item">
                        <img src="" class="d-block w-100" alt="Gambar 5">
                    </div>
                     <div class="carousel-item">
                        <img src="" class="d-block w-100" alt="Gambar 6">
                    </div>
                     <div class="carousel-item">
                        <img src="" class="d-block w-100" alt="Gambar 7">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <div class="col-md-6">
            <section id="about" class="text-center">
                <h2 class="fw-bold mb-3" style="color:#1337A9;" id="about">ABOUT</h2>
                <p class="text-muted mx-auto" style="max-width:700px; text-align:justify;">SMKN Idaman Bangsa Bandung adalah sekolah kejuruan yang berkomitmen membentuk generasi berkarakter,kreatif, dan berdaya saing global. Dengan tenaga pendidik profesional serta fasilitas modern,kami siap mencetak lulusan unggul dan siap kerja.</p>
            </section>
        </div>
    </div>

    <section id="academics" class="mb-5">
        <h2 class="fw-bold text-center mb-4" style="color:#1337A9;" id="academics">ACADEMICS</h2>
        <div class="row justify-content-center" style="bold">

            @php
                $majors = [
                    ['icon' => 'fa-laptop-code', 'title' => 'Pengembangan Perangkat Lunak dan Gim', 'desc' => 'Mempelajari cara membuat aplikasi dan gim, mulai dari pemrograman, desain, hingga pengujian perangkat lunak.'],
                    ['icon' => 'fa-microchip', 'title' => 'Teknik Jaringan Komputer & Telekomunikasi', 'desc' => 'Mempelajari instalasi, pengelolaan, dan perawatan jaringan komputer serta sistem komunikasi.'],
                    ['icon' => 'fa-palette', 'title' => 'Desain Komunikasi Visual', 'desc' => 'Fokus pada seni dan teknologi untuk membuat desain grafis, animasi, dan karya visual kreatif.'],
                    ['icon' => 'fa-chart-line', 'title' => 'Pemasaran', 'desc' => 'Belajar strategi promosi, penjualan, dan membangun hubungan baik dengan pelanggan.'],
                    ['icon' => 'fa-briefcase', 'title' => 'Manajemen Perkantoran dan Layanan Bisnis', 'desc' => 'Mempelajari administrasi, surat-menyurat, arsip, dan pelayanan bisnis di kantor modern.'],
                    ['icon' => 'fa-utensils', 'title' => 'Kuliner', 'desc' => 'Mempelajari cara mengolah, menyajikan, dan mengelola makanan serta minuman secara profesional.'],
                    ['icon' => 'fa-hotel', 'title' => 'Perhotelan', 'desc' => 'Fokus pada pelayanan tamu, tata graha, front office, dan manajemen operasional hotel.']
                ];
            @endphp

            @foreach ($majors as $major)
                <div class="col-md-3 mb-4 d-flex align-items-stretch ">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <i class="fas {{ $major['icon'] }} fa-2x mb-3" style="color:#1337A9;"></i>
                        <h5 class="fw-semibold">{{ $major['title'] }}</h5>
                        <p class="text-muted small">{{ $major['desc'] }}</p>
                    </div>
                </div>
            @endforeach

        </div>
    </section>

    <section id="events" class="mb-5">
        <h2 class="fw-bold text-center mb-4" style="color:#1337A9;" id="events">EVENTS</h2>
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1596495577886-d920f1fb7238" class="card-img-top" alt="event">
                    <div class="card-body text-center">
                        <h5 class="fw-semibold">Lomba Inovasi Teknologi</h5>
                        <p class="text-muted small">Ajang unjuk kreativitas dan inovasi siswa SMK Idaman Bangsa.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="mb-5">
        <h2 class="fw-bold text-center mb-4" style="color:#1337A9;" id="galery">GALLERY</h2>

        <div class="scroller">
            <ul class="scroller-inner text-center">

                @php
                $galleryItems = [
                    ['img' => 'images/bantara.jpg', 'alt' => 'Bantara', 'desc' => 'Kegiatan Bantara Angkatan 29 SMK Wikrama Bogor'],
                    ['img' => 'images/kompra.jpg', 'alt' => 'Kompra', 'desc' => 'Selfie Bersama di Hari ke-2 di Event Kompra 2025'],
                    ['img' => 'images/latihan.jpg', 'alt' => 'latihan', 'desc' => 'Selfie Bersama Disore Hari Setelah Latihan Persiapan Lomba'],
                    ['img' => 'images/industri.jpg', 'alt' => 'industri', 'desc' => 'Selfie Bersama di Depan PT. OneTect Setelah Kunjungan Industri Produktif'],
                    ['img' => 'images/hariguru.jpeg', 'alt' => 'hariguru', 'desc' => 'Selfie Bersama Anggota Dewan Ambalan dan Calon Dewan Ambalan di hari guru'],
                    ['img' => 'images/matrik.jpg', 'alt' => 'matrik', 'desc' => 'Selfie Bersama Teman-Teman Matrik P3, ka Azkiya, ka Azka, ka Aman di Ruangan 320'],
                ];
                @endphp

                @foreach ($galleryItems as $item)
                <li>
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ $item['img'] == 'images/bantara.jpg' || $item['img'] == 'images/kompra.jpg' ? asset($item['img']) : $item['img'] }}"
                             class="card-img-top gallery-img" alt="{{ $item['alt'] }}">
                        <div class="card-body d-flex flex-column">
                            <p class="card-text small text-muted">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                </li>
                @endforeach

            </ul>
        </div>
    </section>

    <section id="contact" class="text-center mb-5">
        <h2 class="fw-bold mb-3" style="color:#1337A9;" id="contact">CONTACT</h2>
        <p class="text-muted">Untuk informasi lebih lanjut, silakan hubungi kami di bawah ini.</p>
        <a href="mailto:info@smkidamanbangsa.sch.id" class="btn text-white px-4" style="background-color:#1337A9;">Email Kami</a>
    </section>

</div>


<style>
    .scroller {
        max-width: 100%;
        overflow: hidden;
        -webkit-mask: linear-gradient(90deg, transparent, white 10%, white 90%, transparent);
        mask: linear-gradient(90deg, transparent, white 10%, white 90%, transparent);
    }

    .scroller-inner {
        display: flex;
        flex-wrap: nowrap;
        gap: 1rem;
        padding-block: 1rem;
        list-style: none;
        padding-left: 0;
        margin: 0;
        width: max-content;
        animation: scroll 60s linear infinite;
    }

    @keyframes scroll {
        to {
            transform: translate(calc(-50% - 0.5rem));
        }
    }

        flex-shrink: 0;
        width: 300px;
    }

    .scroller-inner .card {
        overflow: hidden;
    }

    .scroller-inner .gallery-img {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }

    .scroller:hover .scroller-inner {
        animation-play-state: paused;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const scroller = document.querySelector('.scroller-inner');

        if (scroller) {
            const scrollerContent = Array.from(scroller.children);
            scrollerContent.forEach(item => {
                const duplicatedItem = item.cloneNode(true);
                duplicatedItem.setAttribute('aria-hidden', true);
                scroller.appendChild(duplicatedItem);
            });
        }
    });
</script>


@endsection
