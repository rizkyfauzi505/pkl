<html>
    <head>
        <title>permintaan</title>
        <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Satoshi', sans-serif;
          }

        body {
            display: flex;
            height: 100vh;
            background-color: #f4f4f4;
        }

/* Sidebar */
        .sidebar {
        width: 220px;
        background-color: #084C61;
        color: white;
        display: flex;
        flex-direction: column;
        padding: 20px 0;
        }

        .sidebar h2 {
        text-align: center;
        font-size: 18px;
        background-color: #3B82F6;
        padding: 10px;
        }

        .sidebar .profile {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px 0;
        }

        .sidebar .profile img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin-bottom: 10px;
        }

        .sidebar .profile span {
        margin-top: 5px;
        }

        .sidebar .menu {
        display: flex;
        flex-direction: column;
        }

        .sidebar .menu a {
        padding: 10px 20px;
        color: white;
        text-decoration: none;
        transition: background-color 0.2s ease;
        }

        .sidebar .menu a:hover,
        .sidebar .menu a.active {
        background-color: #607D8B;
        }

/* Main Content */
    .main {
        flex: 1;
        padding: 20px;
        }

/* Navbar */
    .navbar {
        background-color: #3B82F6;
        color: white;
        padding: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        }

/* Search */
    .search {
        margin: 30px 0;
        }

    .search input {
        padding: 10px;
        width: 300px;
        border-radius: 25px;
        border: 1px solid #ccc;
        outline: none;
    }
    .input-grid {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin-top: 30px;
    }

    .input-row {
        display: flex;
        gap: 20px;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        flex: 1; /* agar dua kolom rata */
    }
    label {
        margin: 10px 10px;
    }
    button {
  padding: 10px 20px;
  background-color: #3B82F6;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button:hover {
  background-color: #2563EB;
}
</style>
    </head>
    <body>
        <div class="sidebar">
            <h2>Halaman Guru</h2>
            <div class="profile">
            <img src="{{ asset('foto/icon.png') }}" alt="Admin">
            <span>Nama Admin</span>
        </div>
        <div class="menu">
            <a href="#" class="active">Dashboard</a>
            <!-- <a href="#">Guru</a> -->
            <a href="/logout">Logout</a>
        </div>
        </div>

        <div class="main">
            <div class="navbar">
            <div>☰</div>
            </div>
            <div class="search">
                <input type="text"placeholder="Search">
      <form action="/submit-barang" method="POST" class="input-grid">
  <div class="input-row">
    <div class="form-group">
      <label for="nama">Nama Barang</label>
      <input type="text" id="nama" name="nama" placeholder="masukkan nama barang">
    </div>
    <div class="form-group">
      <label for="jumlah">Jumlah</label>
      <input type="text" id="jumlah" name="jumlah" placeholder="Input 2">
    </div>
  </div>
  <div class="input-row">
    <div class="form-group">
      <label for="tempat">Tempat</label>
      <input type="text" id="tempat" name="tempat" placeholder="Input 3">
    </div>
    <div class="form-group">
      <label for="tanggal">Tanggal Permintaan</label>
      <input type="date" id="tanggal" name="tanggal">
    </div>
  </div>
  <div class="button-container">
    <button type="submit">Kirim Permintaan</button>
  </div>
</form>

</div>

    </body>
</html>