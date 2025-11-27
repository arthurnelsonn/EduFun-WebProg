<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduFun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Warna Pastel Kuning Muda sesuai request */
        body { background-color: #fdfdf6; } 
        .navbar { background-color: #FFFFFF; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .nav-link { color: #333; font-weight: 500; }
        .nav-link.active { color: #000; font-weight: bold; text-decoration: underline; }
        .footer { background-color: #1a1f36; color: white; padding: 20px 0; text-align: center; }
        .btn-custom { background-color: #1a1f36; color: white; border-radius: 20px; padding: 5px 20px; text-decoration: none;}
        .btn-custom:hover { background-color: #333; color: #fff; }
    </style>
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-light py-3">
      <div class="container">
        <a class="navbar-brand fw-bold fst-italic" href="{{ route('home') }}">EduFun</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav gap-3">
            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                Category
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('category', 'data-science') }}">Data Science</a></li>
                <li><a class="dropdown-item" href="{{ route('category', 'network-security') }}">Network Security</a></li>
              </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="{{ route('writers') }}">Writers</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('popular') }}">Popular</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container my-5" style="min-height: 70vh;">
        @yield('content')
    </div>

    <footer class="footer mt-auto">
        <div class="container">
            <p class="mb-0">© EduFun 2025 | Web Programming | Arthur Nelson Kings Pranoto | 2702276304</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>