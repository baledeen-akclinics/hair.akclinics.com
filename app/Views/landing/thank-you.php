<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Thank You | AK Clinics</title>
  <meta name="robots" content="noindex,nofollow">
  <style>
    body{margin:0;font:400 16px/1.5 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#fff;color:#0f172a}
    .wrap{max-width:560px;margin:0 auto;padding:48px 20px;text-align:center}
    h1{font-size:28px;font-weight:800;margin:0 0 12px}
    p{color:#475467;margin:0 0 24px}
    a.btn{display:inline-block;background:#fd7e14;color:#fff;text-decoration:none;font-weight:700;padding:12px 22px;border-radius:10px}
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Thank you</h1>
    <p>Your request has been submitted. Our team will contact you shortly.</p>
    <a class="btn" id="backLink" href="/">Back to page</a>
  </div>
  <script>
    (function () {
      var params = new URLSearchParams(window.location.search);
      var back = params.get('back') || '/';
      if (back.charAt(0) !== '/') back = '/';
      document.getElementById('backLink').href = back;
    })();
  </script>
</body>
</html>
