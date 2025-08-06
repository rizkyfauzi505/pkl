<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    .card-link {
      text-decoration: none;
      color: inherit;
    }

    .card {
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: scale(1.03);
      cursor: pointer;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Halaman Guru</h2>
    <div class="profile">
      <img src="{{ asset('foto/your-photo.jpg') }}" alt="Profile" />
      <p>Welkam, {{ Auth::user()?->username ?? 'Guest' }}</p>
    </div>
    <div class="menu">
      <a href="#">Dashboard</a>
      <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" style="background:none;border:none;padding:0;color:blue;cursor:pointer;">Logout</button>
      </form>
    </div>
  </div>

  <div class="main">
    <div class="navbar">
      <h3>Welcome back, {{ Auth::user()?->username ?? 'John' }}!</h3>
      <span>{{ \Carbon\Carbon::now()->translatedFormat('F d, Y') }}</span>
    </div>

    <div class="search">
      <input type="text" placeholder="Search..." />
    </div>

    <div class="cards">
      <a href="{{ route('minta') }}" class="card-link">
        <div class="card red">
          <i class="fas fa-users"></i>
          <div class="count">120</div>
          <div class="label">Stok</div>
        </div>
      </a>
      <a href="{{ route('minta') }}" class="card-link">
        <div class="card blue">
          <i class="fas fa-chart-line"></i>
          <div class="count">76%</div>
          <div class="label">Baru Ditambahkan</div>
        </div>
      </a>
      <a href="{{ route('minta') }}" class="card-link">
        <div class="card green">
          <i class="fas fa-dollar-sign"></i>
          <div class="count">$12K</div>
          <div class="label">Tambah Permintaan</div>
        </div>
      </a>
    </div>
  </div>
</body>
</html>
