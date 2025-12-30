<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Persuratan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

  <style>
    body {
      overflow-x: hidden;
      background-color: #f8f9fa;
      font-family: "Segoe UI", sans-serif;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 250px;
      background-color: #212529;
      color: white;
      z-index: 1050;
      transform: translateX(0);
      transition: transform 0.4s ease;
      box-shadow: 3px 0 10px rgba(0, 0, 0, 0.25);
    }

    .sidebar.hidden {
      transform: translateX(-260px);
    }

    .sidebar h5 {
      text-align: center;
      margin-top: 1rem;
      font-size: 1.2rem;
    }

    .sidebar .nav-link {
      color: #fff;
      border-radius: 8px;
      margin: 4px 8px;
      font-size: 0.95rem;
      transition: background-color 0.2s, color 0.2s;
    }

    .sidebar .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.15);
    }

    /* Menu aktif */
    .sidebar .nav-link.active {
      background-color: #0d6efd;
      color: #fff !important;
      font-weight: 600;
    }

    /* Tombol Toggle */
    .toggle-btn {
      position: fixed;
      top: 12px;
      left: 12px;
      z-index: 1100;
      background-color: #212529;
      color: white;
      border: none;
      border-radius: 6px;
      padding: 8px 12px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .toggle-btn:hover {
      background-color: #0d6efd;
    }

    /* Konten utama */
    .content {
      transition: margin-left 0.4s ease;
      margin-left: 250px;
      padding: 20px;
    }

    .content.full {
      margin-left: 0;
    }

    /* Overlay untuk mobile */
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: 1040;
      display: none;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .overlay.show {
      display: block;
      opacity: 1;
    }

    /* Responsif untuk mobile */
    @media (max-width: 991.98px) {
      .sidebar {
        transform: translateX(-260px);
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .content {
        margin-left: 0 !important;
        padding: 16px;
      }

      .toggle-btn {
        top: 10px;
        left: 10px;
        padding: 6px 10px;
      }

      .sidebar h5 {
        font-size: 1rem;
      }

      .sidebar .nav-link {
        font-size: 0.9rem;
        padding: 10px 12px;
      }
    }
  </style>
</head>
<body>

  <!-- Tombol Toggle Sidebar -->
  <button class="toggle-btn" id="toggleSidebar">☰</button>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <h5>ARSIP SURAT</h5>
    <ul class="nav flex-column mt-3 px-2">
      <li class="nav-item"><a href="dashboard.php" class="nav-link">🏠 Dashboard</a></li>
      <li class="nav-item"><a href="surat_masuk.php" class="nav-link">📥 Surat Masuk</a></li>
      <li class="nav-item"><a href="surat_keluar.php" class="nav-link">📤 Surat Keluar</a></li>
      <li class="nav-item"><a href="logout.php" class="nav-link">🚪 Log out</a></li>
    </ul>
  </div>

  <!-- Overlay (untuk mobile) -->
  <div class="overlay" id="overlay"></div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    const overlay = document.getElementById('overlay');
    const menuLinks = document.querySelectorAll('.sidebar .nav-link');

    // Toggle sidebar
    toggleBtn.addEventListener('click', () => {
      if (window.innerWidth >= 992) {
        sidebar.classList.toggle('hidden');
        content.classList.toggle('full');
      } else {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
      }
    });

    // Tutup overlay saat diklik
    overlay.addEventListener('click', () => {
      sidebar.classList.remove('show');
      overlay.classList.remove('show');
    });

    // Tutup sidebar otomatis saat klik menu di HP
    menuLinks.forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 992) {
          sidebar.classList.remove('show');
          overlay.classList.remove('show');
        }
      });
    });

    // Reset saat resize ke desktop
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 992) {
        overlay.classList.remove('show');
        sidebar.classList.remove('show');
      }
    });

    // Menu aktif otomatis
    const currentPage = window.location.pathname.split('/').pop();
    menuLinks.forEach(link => {
      const linkPage = link.getAttribute('href');
      if (linkPage === currentPage) {
        link.classList.add('active');
      }
    });
  </script>
</body>
</html>
