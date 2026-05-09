<!DOCTYPE html>
<html>
<head>
    <title>Detail Wisata - {{ $wisata['nama'] }}</title>
    <style>
        .container { width: 80%; margin: auto; font-family: Arial; }

        .main-img { 
            width: 100%; 
            height: 400px; 
            object-fit: cover; 
            border-radius: 10px; 
        }

        .gallery { 
            display: flex; 
            gap: 10px; 
            margin-top: 20px; 
            flex-wrap: wrap; 
        }

        .gallery img { 
            width: 200px; 
            height: 150px; 
            object-fit: cover; 
            border-radius: 8px; 
            cursor: pointer; 
        }

        .map-frame { 
            margin-top: 20px; 
            width: 100%; 
            height: 400px; 
            border: 0; 
        }

        /* ⭐ RATING STYLE */
        .rating {
            margin: 15px 0;
        }

        .star {
            font-size: 30px;
            cursor: pointer;
            color: #555;
        }

        .star.selected {
            color: gold;
        }

        .avg-stars {
            margin-top: 10px;
        }

        .filled {
            color: gold;
            font-size: 22px;
        }

        .empty {
            color: gray;
            font-size: 22px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>{{ $wisata['nama'] }}</h1>

    <img src="{{ asset('image/' . $wisata['gambar']) }}" class="main-img">

    <p style="text-align: justify; line-height: 1.6;">
        {{ $wisata['deskripsi'] }}
    </p>

    <!-- RATING INPUT -->
    <h3>Beri Rating:</h3>
    <div class="rating" data-id="{{ $wisata['id'] }}">
        @for ($i = 1; $i <= 5; $i++)
            <span class="star">★</span>
        @endfor
    </div>

    <!-- RATA-RATA -->
    <h3>Rating Pengunjung:</h3>

    @php
        $avg = $wisata['avg_rating'] ?? 0;
        $full = floor($avg);
        $empty = 5 - $full;
    @endphp

    <div class="avg-stars">
        @for ($i = 0; $i < $full; $i++)
            <span class="filled">★</span>
        @endfor

        @for ($i = 0; $i < $empty; $i++)
            <span class="empty">☆</span>
        @endfor
    </div>

    <p class="avg-text">({{ $avg }})</p>

    <h3>Galeri Foto</h3>
    <div class="gallery">
        @foreach($wisata['galery'] as $foto)
            <img src="{{ asset('image/' . $foto) }}">
        @endforeach
    </div>

    <h3>Lokasi:</h3>
    <iframe src="{{ $wisata['map'] }}" class="map-frame" allowfullscreen loading="lazy"></iframe>

</div>

<!-- SCRIPT RATING -->
<script>
const rating = document.querySelector('.rating');
const stars = rating.querySelectorAll('.star');
const wisataId = rating.getAttribute('data-id');

stars.forEach((star, index) => {
    star.addEventListener('click', () => {
        let value = index + 1;

        stars.forEach(s => s.classList.remove('selected'));

        for (let i = 0; i <= index; i++) {
            stars[i].classList.add('selected');
        }

        fetch('/rating', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                wisata_id: wisataId,
                rating: value
            })
        })
        .then(res => res.json())
        .then(data => {

            let avg = data.average;
            let full = Math.floor(avg);
            let empty = 5 - full;

            let html = "";

            for (let i = 0; i < full; i++) {
                html += '<span class="filled">★</span>';
            }

            for (let i = 0; i < empty; i++) {
                html += '<span class="empty">☆</span>';
            }

            document.querySelector('.avg-stars').innerHTML = html;
            document.querySelector('.avg-text').innerText = '(' + avg + ')';
        });
    });
});
</script>

</body>
</html>