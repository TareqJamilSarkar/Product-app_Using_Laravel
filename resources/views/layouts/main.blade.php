<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sayed bhai's Product</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
      :root{
        --bg: #0f172a; /* near-black for contrast */
        --panel: #0f172a;
        --muted: #94a3b8;
        --card-bg: #ffffff;
        --accent: #06b6d4; /* teal */
        --accent-2: #7c3aed; /* purple */
        --shadow: 0 12px 30px rgba(2,6,23,0.12);
      }

      html,body{height:100%;margin:0}
      body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:linear-gradient(180deg,#f8fafc 0%, #f1f5f9 100%);color:#0f172a}
      .container{max-width:1100px;margin:36px auto;padding:0 20px}
      header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px}
      .card{background:var(--card-bg);border-radius:14px;padding:16px;box-shadow:var(--shadow);transition:transform .18s ease,box-shadow .18s ease}
      .card:hover{transform:translateY(-6px)}
      .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
      @media (max-width:900px){.grid{grid-template-columns:repeat(2,1fr)}}
      @media (max-width:600px){.grid{grid-template-columns:1fr}}
      img{max-width:100%;border-radius:10px;display:block}
      .product-name{font-weight:700;margin:10px 0;color:#0b1220}
      .price{color:var(--accent);font-weight:800}
      a.button{display:inline-block;padding:8px 14px;background:linear-gradient(90deg,var(--accent),var(--accent-2));color:white;border-radius:10px;text-decoration:none;font-weight:600;box-shadow:0 6px 18px rgba(12,20,40,0.12)}
      form input, form textarea{width:100%;padding:10px;margin-top:8px;border:1px solid #e6e9ef;border-radius:10px}
      .muted{color:var(--muted);font-size:14px}
      .admin-top{display:flex;gap:10px;align-items:center}
      .danger{background:#ef4444}
      footer{margin-top:40px;text-align:center;color:var(--muted);font-size:13px}
    </style>
  </head>
  <body>
    <div class="container">
      <header>
        <div>
          <h1>Sayed bhai's Product</h1>
          <div class="muted">Aesthetic product showcase & admin</div>
        </div>
        <div class="admin-top">
          @if(request()->is('admin/*'))
            <a class="button" href="{{ route('admin.logout') }}" style="background:#ef4444">Logout & Go Home</a>
          @else
            <a class="button" href="{{ route('products.index') }}">Products</a>
            <a class="button" href="{{ route('admin.products.index') }}">Admin</a>
          @endif
        </div>
      </header>

      @if(session('success'))
        <div class="card" style="margin-bottom:16px;color:#064e3b;background:#ecfdf5">{{ session('success') }}</div>
      @endif

      @yield('content')

      <footer>
        Built with care — beautiful, simple product listings
      </footer>
    </div>
  </body>
</html>
