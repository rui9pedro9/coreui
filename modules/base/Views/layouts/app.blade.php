<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Lacatoni')</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;600;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    <style>
      :root {
        --bg: #f4f2ee;
        --surface: #ffffff;
        --surface-2: #f8f7f4;
        --ink: #1f1f1c;
        --ink-muted: #6b655c;
        --accent: #c46a2a;
        --accent-2: #1f6f7a;
        --border: #e5dfd6;
        --shadow: 0 16px 40px rgba(24, 20, 16, 0.08);
      }

      * { box-sizing: border-box; }

      body {
        margin: 0;
        font-family: "Manrope", "Segoe UI", sans-serif;
        color: var(--ink);
        background:
          radial-gradient(circle at 10% 10%, #f9f4ee 0%, transparent 45%),
          radial-gradient(circle at 90% 0%, #f0ece6 0%, transparent 40%),
          var(--bg);
      }

      a { color: inherit; text-decoration: none; }

      .app {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 260px 1fr;
      }

      .sidebar {
        background: #12100e;
        color: #f7f3ed;
        padding: 28px 22px;
        display: flex;
        flex-direction: column;
        gap: 32px;
      }

      .brand {
        font-family: "Playfair Display", serif;
        font-size: 24px;
        letter-spacing: 0.8px;
        display: flex;
        flex-direction: column;
      }

      .brand span {
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(247, 243, 237, 0.7);
        font-family: "Manrope", sans-serif;
      }

      .nav {
        display: flex;
        flex-direction: column;
        gap: 10px;
      }

      .nav a {
        padding: 10px 14px;
        border-radius: 12px;
        color: rgba(247, 243, 237, 0.8);
        display: flex;
        align-items: center;
        gap: 10px;
        transition: background 0.2s ease, color 0.2s ease;
      }

      .nav a.active,
      .nav a:hover {
        background: rgba(196, 106, 42, 0.2);
        color: #fff;
      }

      .nav small {
        color: rgba(247, 243, 237, 0.5);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-top: 20px;
        margin-bottom: 6px;
        font-size: 11px;
      }

      .content {
        padding: 28px 36px 50px;
      }

      .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        gap: 16px;
      }

      .page-title h1 {
        font-family: "Playfair Display", serif;
        font-size: 28px;
        margin: 0;
      }

      .page-title p {
        margin: 4px 0 0;
        color: var(--ink-muted);
        font-size: 14px;
      }

      .actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
      }

      .btn {
        padding: 10px 16px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
      }

      .btn-primary {
        background: var(--accent);
        color: #fff;
        box-shadow: 0 10px 20px rgba(196, 106, 42, 0.22);
      }

      .btn-secondary {
        background: var(--surface);
        border-color: var(--border);
        color: var(--ink);
      }

      .btn:hover {
        transform: translateY(-1px);
      }

      .grid {
        display: grid;
        gap: 18px;
      }

      .grid-3 {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      }

      .card {
        background: var(--surface);
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: var(--shadow);
        border: 1px solid rgba(229, 223, 214, 0.7);
      }

      .card h3 {
        margin: 0;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--ink-muted);
      }

      .card strong {
        display: block;
        font-size: 26px;
        margin-top: 8px;
      }

      .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
      }

      .table th,
      .table td {
        padding: 12px 10px;
        border-bottom: 1px solid var(--border);
      }

      .table th {
        text-align: left;
        color: var(--ink-muted);
        font-weight: 600;
      }

      .badge {
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(31, 111, 122, 0.12);
        color: var(--accent-2);
      }

      .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
      }

      label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--ink-muted);
        margin-bottom: 6px;
      }

      input,
      select,
      textarea {
        width: 100%;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 10px 12px;
        font-family: "Manrope", sans-serif;
        background: var(--surface-2);
      }

      textarea { resize: vertical; min-height: 110px; }

      @media (max-width: 900px) {
        .app { grid-template-columns: 1fr; }
        .sidebar { position: sticky; top: 0; z-index: 10; }
      }
    </style>
  </head>
  <body>
    <div class="app">
      @include('base::partials.sidebar')
      <div class="content">
        <div class="topbar">
          <div class="page-title">
            <h1>@yield('page_title', 'Painel')</h1>
            <p>@yield('page_subtitle', 'Visao geral operacional')</p>
          </div>
          <div class="actions">
            @yield('page_actions')
          </div>
        </div>

        @yield('content')
      </div>
    </div>
  </body>
</html>
