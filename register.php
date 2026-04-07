<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Wisata Wonogiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body style="background-color: #f8f9fa; display: flex; flex-direction: column; min-height: 100vh;">

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #112a46;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="home.php"><i class="fa-solid fa-map-location-dot me-2"></i>Wisata Wonogiri</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-lg-3 px-4" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold" style="color: #112a46;">Buat Akun Baru</h3>
                        <p class="text-muted">Bergabunglah untuk menyimpan destinasi favoritmu</p>
                    </div>
                    
                    <form onsubmit="prosesRegister(event)">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold">Nama Lengkap</label>
                            <input type="text" id="namaRegister" class="form-control form-control-lg bg-light" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold">Email</label>
                            <input type="email" class="form-control form-control-lg bg-light" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold">Password</label>
                            <input type="password" class="form-control form-control-lg bg-light" placeholder="Buat password (min. 6 karakter)" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg mb-3 fw-bold">Daftar Sekarang</button>
                        <div class="text-center">
                            <small class="text-muted">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold">Login di sini</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-white text-center py-4 mt-auto" style="background-color: #112a46;">
        <p class="mb-0">© 2026 Destinasi Wisata Wonogiri. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function prosesRegister(event) {
            event.preventDefault(); // Mencegah form merefresh halaman
            
            // Mengambil nama yang diketik untuk disapa
            let nama = document.getElementById("namaRegister").value;
            
            // Memunculkan alert sukses
            alert("Pendaftaran Berhasil!\nSelamat bergabung, " + nama + ". Silakan login dengan akun barumu.");
            
            // Mengarahkan pengguna ke halaman Login setelah klik OK
            window.location.href = "login.php";
        }
    </script>
</body>
</html>