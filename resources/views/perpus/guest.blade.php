<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Mode - Perpustakaan FTIK USM</title>

    <style>
        body{
            margin:0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #7b6cff, #6cc0ff);
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .card{
            background:white;
            width:400px;
            padding:30px;
            border-radius:15px;
            text-align:center;
            box-shadow:0 4px 18px rgba(0,0,0,0.12);
        }

        h2{
            margin-bottom:5px;
            color:#3f3d56;
        }

        p{
            color:#555;
            line-height:1.5;
        }

        .btn-primary{
            background:#6c63ff;
            color:white;
            border:none;
            padding:12px 18px;
            border-radius:8px;
            cursor:pointer;
            font-size:15px;
            width:100%;
            margin-top:20px;
            transition:.2s;
        }

        .btn-primary:hover{
            background:#5247ff;
        }

        .link{
            margin-top:15px;
        }

        a{
            color:#6c63ff;
            text-decoration:none;
            font-weight:600;
        }

        a:hover{
            text-decoration:underline;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Halo Pengunjung 👋</h2>

    <p>
        Anda berada dalam <strong>Mode Tamu</strong>.<br>
        Anda dapat melihat halaman ini, tetapi <strong>tidak dapat mengakses
        atau mengelola data buku, anggota, maupun transaksi</strong>.
    </p>

    <form action="{{ route('login') }}" method="GET">
        <button class="btn-primary" type="submit">
            Login untuk akses penuh
        </button>
    </form>

    <p class="link">
        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>

</body>
</html>
