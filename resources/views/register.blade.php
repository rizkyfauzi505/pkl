<form action="{{ url('/register') }}" method="POST"> 
    @csrf

    <div>
        <label for="nip">NIP</label>
        <input type="text" id="nip" name="nip" placeholder="Masukkan NIP" required>
    </div>

    <div>
        <label for="nama_guru">Nama</label>
        <input type="text" id="nama_guru" name="nama_guru" placeholder="Masukkan nama" required>
    </div>

    <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
    </div>

    <div>
        <label for="role">Masuk sebagai</label>
        <select name="role" id="role" required>
            <option value="admin">Admin</option>
            <option value="guru">Guru</option>
        </select>
    </div>

    <div>
        <input type="submit" value="Mendaftar">
    </div>

    <p class="klik">Sudah punya akun? <a href="{{ url('/login') }}">Login di sini</a></p>
</form>
