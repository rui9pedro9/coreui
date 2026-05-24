<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Lacatoni | Login')</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;600;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    <style>
      :root {
        --bg: #f3efe9;
        --card: #ffffff;
        --ink: #1f1f1c;
        --ink-muted: #6b655c;
        --accent: #c46a2a;
        --border: #e5dfd6;
      }

      * { box-sizing: border-box; }
      body {
        margin: 0;
        font-family: "Manrope", "Segoe UI", sans-serif;
        color: var(--ink);
        background:
          radial-gradient(circle at 12% 10%, #f9f4ee 0%, transparent 45%),
          radial-gradient(circle at 90% 0%, #f0ece6 0%, transparent 40%),
          var(--bg);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
      }

      .wrap {
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        gap: 28px;
        max-width: 980px;
        width: 100%;
        align-items: stretch;
      }

      .hero {
        background: #12100e;
        color: #f7f3ed;
        border-radius: 22px;
        padding: 36px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
      }

      .brand {
        font-family: "Playfair Display", serif;
        font-size: 28px;
      }

      .hero p {
        margin: 12px 0 0;
        color: rgba(247, 243, 237, 0.7);
      }

      .hero small {
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 12px;
        color: rgba(247, 243, 237, 0.6);
      }

      .card {
        background: var(--card);
        border-radius: 22px;
        padding: 32px;
        border: 1px solid var(--border);
        box-shadow: 0 24px 40px rgba(24, 20, 16, 0.08);
      }

      h1 {
        font-family: "Playfair Display", serif;
        margin: 0 0 8px;
        font-size: 26px;
      }

      p {
        margin: 0 0 24px;
        color: var(--ink-muted);
      }

      label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--ink-muted);
        display: block;
        margin-bottom: 6px;
      }

      input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid var(--border);
        margin-bottom: 16px;
        font-family: "Manrope", sans-serif;
      }

      .btn {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: none;
        background: var(--accent);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
      }

      .helper {
        margin-top: 14px;
        font-size: 13px;
        color: var(--ink-muted);
      }

      @media (max-width: 880px) {
        .wrap {
          grid-template-columns: 1fr;
        }
        .hero {
          order: 2;
        }
      }
    </style>
  </head>
  <body>
    @yield('content')
  </body>
</html>
