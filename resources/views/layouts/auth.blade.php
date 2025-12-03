<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'Auth') - Perpustakaan</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg1: #6c63ff;
      --bg2: #9b7bff;
      --card-bg: rgba(255,255,255,0.95);
      --accent: linear-gradient(90deg,#6c63ff,#8b79ff);
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: radial-gradient(circle at 10% 20%, rgba(255,255,255,0.06), transparent 5%),
                  radial-gradient(circle at 90% 80%, rgba(255,255,255,0.04), transparent 5%),
                  linear-gradient(135deg,var(--bg1),var(--bg2));
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;

      
    }

    /* container card */
    .auth-card{
      width:100%;
      max-width:900px;
      background: transparent;
      border-radius:14px;
      padding:40px;
      box-shadow: 0 20px 60px rgba(17,24,39,0.25);
      display:grid;
      grid-template-columns: 1fr 480px;
      gap:24px;
      align-items:center;
    }

    /* left illustration / decorative area */
    .auth-hero{
      background: rgba(255,255,255,0.06);
      border-radius:12px;
      padding:34px;
      color:rgba(255,255,255,0.95);
      display:flex;
      flex-direction:column;
      gap:18px;
      align-items:flex-start;
      justify-content:center;
      min-height:380px;
    }
    .auth-hero h2{margin:0;font-size:28px;letter-spacing:-0.4px}
    .auth-hero p{margin:0;opacity:0.9;line-height:1.4}
    .blobs{
      position:relative;
      width:100%;
      height:140px;
      margin-top:8px;
    }
    .circle{
      position:absolute;
      border-radius:999px;
      filter: blur(28px);
      opacity:0.28;
    }
    .c1{width:120px;height:120px;background:#ffffff;left:-30px;top:10px;opacity:0.08}
    .c2{width:200px;height:200px;background:#ffffff;right:-60px;bottom:-40px;opacity:0.06}
    .c3{width:80px;height:80px;background:#ffffff;left:60px;bottom:-30px;opacity:0.04}

    /* form card */
    .auth-form {
      background: var(--card-bg);
      border-radius:12px;
      padding:28px;
      box-shadow: 0 6px 20px rgba(11,15,25,0.12);
    }

    .auth-form h3{margin:0 0 8px 0;font-weight:600}
    .auth-form p.lead{margin:0 0 18px 0;color:#6b7280}

    .btn-google{
      display:flex;
      align-items:center;
      gap:10px;
      width:100%;
      border-radius:999px;
      padding:10px 14px;
      border:1px solid rgba(0,0,0,0.06);
      background: rgba(255,255,255,0.95);
      cursor:pointer;
      text-decoration:none;
      color:#111827;
      font-weight:600;
      margin-bottom:12px;
    }
    .btn-google img{width:20px;height:20px}

    .or-sep{
      text-align:center;
      margin:12px 0;
      color:#9ca3af;
      font-size:13px;
    }

    /* input style - underline */
    .form-group{margin-bottom:14px}
    .form-control{
      width:100%;
      border:0;
      border-bottom:2px solid rgba(15,23,42,0.08);
      padding:10px 6px;
      font-size:15px;
      outline:none;
      background:transparent;
    }
    .form-control:focus{
      border-bottom-color: #7c6bff;
      box-shadow:none;
    }
    .form-note{font-size:13px;color:#6b7280;margin-top:6px}

    /* submit */
    .btn-submit{
      width:100%;
      padding:12px;
      border-radius:999px;
      border:0;
      font-weight:700;
      color:white;
      background: linear-gradient(90deg,#6c63ff,#8b79ff);
      cursor:pointer;
      box-shadow: 0 6px 18px rgba(107,99,255,0.22);
      margin-top:8px;
    }

    .small-link{font-size:14px;color:#6b7280;text-align:center;margin-top:12px}
    .small-link a{color:#6c63ff;text-decoration:none;font-weight:600}

    /* responsive */
    @media (max-width: 980px){
      .auth-card{ grid-template-columns: 1fr; padding:20px; gap:18px }
      .auth-hero{min-height:120px}
    }
    
    
    .guest-btn
    {
      display:inline-block;
      margin-top:10px;
      padding:10px 16px;
      border-radius:6px;
      background:#6b7280;
      color:white;
      text-decoration:none;
      transition:0.2s;
    }
     .guest-btn:hover{
      background:#4b5563;
    }
</style>

  </style>
</head>
<body>

  <div class="auth-card" role="main">

    @yield('left') {{-- left hero area --}}

    <div class="auth-form" role="region" aria-label="Authentication form">
      @yield('form')
    </div>

  </div>

</body>
</html>
