<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wisata Wonogiri</title>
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
                    <li class="nav-item"><a class="btn btn-primary ms-lg-3 px-4 active" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-circle-user fa-3x" style="color: #112a46;"></i>
                        <h3 class="fw-bold mt-2" style="color: #112a46;">Selamat Datang!</h3>
                        <p class="text-muted">Silakan login ke akunmu</p>
                    </div>
                    
                    <form onsubmit="prosesLogin(event)">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold">Email</label>
                            <input type="email" id="emailLogin" class="form-control form-control-lg bg-light" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold">Password</label>
                            <input type="password" class="form-control form-control-lg bg-light" placeholder="******" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg mb-3 fw-bold">Login</button>
                        <div class="text-center">
                            <small class="text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none fw-bold">Daftar sekarang</a></small>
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
        function prosesLogin(event) {
            event.preventDefault(); 
        
            let email = document.getElementById("emailLogin").value;
            
          
            alert("Login berhasil!\nSelamat datang, " + email + ".");
            
          
            window.location.href = "home.php";
        }
    </script>
</body>
</html>