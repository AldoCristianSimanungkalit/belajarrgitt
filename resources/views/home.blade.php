<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geosite Tele-Efrata-Sihotang</title>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url("{{ asset('image/tobaa.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        .overlay-page {
            background-color: rgba(0, 0, 0, 0.5);
            min-height: 100vh;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* HERO SECTION */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            width: 100%;
        }

        .hero h1 {
            font-size: 4rem;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 8px;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.8);
        }

        .scroll-hint {
            position: absolute;
            bottom: 30px;
            font-size: 1rem;
            color: #f1c40f;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-10px);
            }

            60% {
                transform: translateY(-5px);
            }
        }

        /* KONTEN UTAMA */
        .main-content {
            padding: 60px 20px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h2.section-title {
            text-align: center;
            color: white;
            margin-bottom: 50px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
            font-size: 2.5rem;
        }

        .container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 80px;
            width: 100%;
        }

        .card {
            border-radius: 20px;
            background-color: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
            transition: all 0.3s ease;
            width: 400px;
            height: 350px;
            overflow: hidden;
            position: relative;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card img.main-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease;
        }

        .card:hover img.main-img {
            transform: scale(1.1);
        }

        .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 25px;
            background: rgba(0, 0, 0, 0.85);
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateY(-100%);
        }

        .card:hover .card-overlay {
            transform: translateY(0);
        }

        .card-overlay h3 {
            margin: 0;
            color: #f1c40f;
            font-size: 1.6rem;
            text-transform: uppercase;
        }

        .ulasan-teks {
            color: #eee;
            font-style: italic;
            font-size: 0.95rem;
            line-height: 1.5;
            margin: 10px 0;
        }

        .visitor-profile {
            display: flex;
            align-items: center;
            margin-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 15px;
            width: 80%;
            justify-content: center;
        }

        .visitor-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid #f1c40f;
            object-fit: cover;
            margin-right: 12px;
        }

        .visitor-name {
            color: white;
            font-size: 0.9rem;
            font-weight: bold;
            text-align: left;
        }

        .visitor-status {
            color: #bbb;
            font-size: 0.75rem;
            display: block;
        }

        .card a {
            text-decoration: none;
        }

        .info-tambahan {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .content-box {
            background-color: rgba(0, 0, 0, 0.6);
            padding: 30px;
            border-radius: 15px;
            max-width: 850px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
        }

        /* STYLE RATING */
        .rating {
            margin: 10px 0;
        }

        .star {
            font-size: 24px;
            color: #555;
            transition: 0.3s;
        }

        .star.selected {
            color: #f1c40f;
            text-shadow: 0 0 5px rgba(241, 196, 15, 0.5);
        }

        .avg-text {
            color: white;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="overlay-page">

    <div class="hero">
        <h1 data-aos="fade-down" data-aos-duration="1500">
            Geosite Tele-Efrata-Sihotang
        </h1>

        <div class="scroll-hint">
            Scroll ke bawah untuk melihat wisata ↓
        </div>
    </div>

    <div class="main-content">

        <h2 class="section-title" data-aos="fade-up">
            Ulasan Wisatawan Samosir
        </h2>

        <div class="container">

            @foreach($wisata as $index => $w)

                @php
                    $dataUlasan = [
                        'Efrata' => [
                            'teks' => 'Air terjun yang luar biasa megah. Sangat direkomendasikan!',
                            'nama' => 'Budi Santoso',
                            'foto' => 'https://i.pravatar.cc/150?u=budi',
                            'status' => 'Local Guide'
                        ],

                        'Sihotang' => [
                            'teks' => 'Pemandangan Danau Toba dari sini tidak ada duanya. Tenang sekali.',
                            'nama' => 'Siti Aminah',
                            'foto' => 'https://i.pravatar.cc/150?u=siti',
                            'status' => 'Traveler'
                        ],

                        'Tele' => [
                            'teks' => 'Spot foto terbaik! Menaranya memberikan pandangan 360 derajat.',
                            'nama' => 'Andi Wijaya',
                            'foto' => 'https://i.pravatar.cc/150?u=andi',
                            'status' => 'Fotografer'
                        ],
                    ];

                    $info = $dataUlasan[$w['nama']] ?? [
                        'teks' => 'Tempat yang sangat indah dan wajib dikunjungi!',
                        'nama' => 'Anonim',
                        'foto' => 'https://i.pravatar.cc/150?u=guest',
                        'status' => 'Pengunjung'
                    ];

                    $ratingValue = round($w['avg_rating'] ?? 0);

                    // path gambar
                    $gambar = asset('image/' . trim($w['gambar']));
                @endphp

                <div class="card"
                     data-aos="fade-up"
                     data-aos-delay="{{ $index * 200 }}"
                     data-aos-duration="1000">

                    <a href="/wisata/{{ $w['id'] }}">

                        <!-- GAMBAR -->
                        <img
                            src="{{ $gambar }}"
                            alt="{{ $w['nama'] }}"
                            class="main-img"
                            onerror="this.src='{{ asset('image/toba.jpg') }}'"
                        >

                        <div class="card-overlay">

                            <h3>{{ $w['nama'] }}</h3>

                            <!-- RATING -->
                            <div class="rating">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span class="star {{ $i <= $ratingValue ? 'selected' : '' }}">
                                        ★
                                    </span>
                                @endfor
                            </div>

                            <p class="avg-text">
                                Rata-rata:
                                <span class="avg">
                                    {{ $w['avg_rating'] ?? 0 }}
                                </span>
                            </p>

                            <p class="ulasan-teks">
                                "{{ $info['teks'] }}"
                            </p>

                            <div class="visitor-profile">

                                <img
                                    src="{{ $info['foto'] }}"
                                    class="visitor-img"
                                    alt="Foto Profil"
                                >

                                <div class="visitor-name">
                                    {{ $info['nama'] }}

                                    <span class="visitor-status">
                                        {{ $info['status'] }}
                                    </span>
                                </div>

                            </div>

                        </div>
                    </a>
                </div>

            @endforeach

        </div>

        <div class="info-tambahan"
             data-aos="zoom-in"
             data-aos-duration="1000">

            <div class="content-box">

                <h2>Tentang Wisata Samosir</h2>

                <p>
                    Kabupaten Samosir menawarkan keindahan alam yang luar biasa,
                    mulai dari air terjun yang megah seperti Efrata hingga
                    pemandangan perbukitan di Sihotang.
                </p>

            </div>
        </div>

    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({
        once: false,
        mirror: true
    });
</script>

</body>
</html>