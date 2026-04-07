<!DOCTYPE html>
<php lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Wisata Wonogiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; flex-direction: column; min-height: 100vh; }
    </style>
</head>
<body>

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
                    <li class="nav-item"><a class="nav-link active" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-lg-3 px-4" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 flex-grow-1">
        <h2 class="text-center fw-bold mb-5" style="color: #112a46;">Hubungi Kami</h2>
        
        <div class="row bg-white shadow-sm p-4 p-md-5 rounded-4 mx-auto" style="max-width: 1000px;">
            
            <div class="col-md-5 mb-4 mb-md-0 pe-md-5 border-end-md">
                <h4 class="fw-bold mb-4">Informasi Kontak</h4>
                <p class="text-muted mb-4">Punya pertanyaan seputar destinasi wisata Wonogiri? Jangan ragu untuk menghubungi tim kami melalui kontak di bawah ini.</p>
                
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fa-solid fa-location-dot fs-5 text-primary me-3"></i>
                        <span class="text-muted">Jl. Pemuda No. 12, Wonogiri, Jawa Tengah</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fa-solid fa-phone fs-5 text-primary me-3"></i>
                        <span class="text-muted">+62 813 1112 2223</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fa-solid fa-envelope fs-5 text-primary me-3"></i>
                        <span class="text-muted">info@wisatawonogiri.com</span>
                    </li>
                </ul>

                <h5 class="fw-bold mt-5 mb-3">Ikuti Kami</h5>
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-outline-primary rounded-circle"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-primary rounded-circle"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-primary rounded-circle"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-md-7 ps-md-5 mt-4 mt-md-0">
                <h4 class="fw-bold mb-4">Kirim Pesan</h4>
                <form onsubmit="kirimPesan(event)">
                    <div class="mb-3">
                        <label class="form-label text-muted">Nama Lengkap</label>
                        <input type="text" id="namaKontak" class="form-control" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Email</label>
                        <input type="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Pesan</label>
                        <textarea class="form-control" rows="5" placeholder="Tulis pesan, kritik, atau saran di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary px-5">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>

    <footer class="text-white text-center py-4 mt-auto" style="background-color: #112a46;">
        <p class="mb-0">© 2026 Destinasi Wisata Wonogiri. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Alert sederhana ketika tombol kirim diklik
        function kirimPesan(event) {
            event.preventDefault();
            let nama = document.getElementById("namaKontak").value;
            alert("Terima kasih " + nama + ", pesan Anda telah berhasil dikirim!");
            event.target.reset(); // Mengosongkan form
        }
    </script>
</body>
</php>