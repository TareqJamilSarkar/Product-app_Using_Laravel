<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logged Out</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:0;padding:0;background:linear-gradient(180deg,#f8fafc 0%, #f1f5f9 100%);height:100vh;display:flex;align-items:center;justify-content:center}
      .logout-container{background:white;border-radius:14px;padding:40px;text-align:center;box-shadow:0 12px 30px rgba(2,6,23,0.12);max-width:400px}
      h1{color:#0f172a;margin-top:0;font-size:24px}
      p{color:#6b7280;line-height:1.6}
      .checkmark{font-size:48px;margin-bottom:12px}
      a{color:#06b6d4;text-decoration:none;font-weight:600}
    </style>
  </head>
  <body>
    <div class="logout-container">
      <div class="checkmark">✓</div>
      <h1>Logged Out</h1>
      <p>{{ $message ?? 'You have been successfully logged out.' }}</p>
      <p style="color:#9ca3af;font-size:13px">Redirecting to home in 3 seconds...</p>
      <p style="margin-top:20px"><a href="{{ route('products.index') }}">Go to home now</a></p>
    </div>

    <script>
      setTimeout(function() {
        window.location.href = "{{ route('products.index') }}";
      }, 3000);
    </script>
  </body>
</html>
