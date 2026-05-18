<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Navigasi</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f2f5;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }
        .choice-card {
            display: block;
            width: 300px;
            text-decoration: none;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .choice-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .choice-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .card-title {
            padding: 20px;
            font-size: 1.1em;
            font-weight: bold;
            color: #333;
            text-align: center;
        }
        .disabled-card {
            filter: grayscale(80%);
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="container">
        @php
            $link = '#';
            $gambar = 'https://via.placeholder.com/400x250/ccc/fff?text=Default';
            $judul = 'Tidak ada aksi'; // Default judul

            // Cek jika user adalah Admin
            if (auth()->user()->role == 'Administrator') {
                $link = route('data-pendaftaran');
                $gambar = asset('storage/pilihan/warranty.png');
                $judul = 'Panel Admin';
            }
            elseif (auth()->user()->role == 'Dealer') {
                $link = route('dealer');
                $gambar = asset('storage/pilihan/warranty.png');
                $judul = 'Dashboard Garansi';
            }
        @endphp

        <a href="{{ $link }}" class="choice-card">
            <img src="{{ $gambar }}" alt="{{ $judul }}">
            <div class="card-title">{{ $judul }}</div>
        </a>


        <a href="{{ route('calculator.index') }}" class="choice-card">
            <img src="{{ asset('storage/pilihan/kalkulasi.gif') }}" alt="Fitur Kalkulasi">
            <div class="card-title">Kalkulasi Window Film</div>
        </a>

    </div>
</body>
</html>