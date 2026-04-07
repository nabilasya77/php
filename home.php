<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajah Wisata Wonogiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-section {
            background: linear-gradient(rgba(17, 42, 70, 0.8), rgba(17, 42, 70, 0.8)), url('https://asset.kompas.com/crops/c77BE3vztV_nZbuGYC9o8g2zK_E=/0x0:0x0/750x500/data/photo/2024/01/27/65b5229440479.jpg') center/cover;
            padding: 100px 0;
            color: white;
        }
        .wisata-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .wisata-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .card-img-top { height: 200px; object-fit: cover; }
        .badge-fasilitas { background-color: #e8f0fe; color: #1a73e8; font-weight: 500; margin-bottom: 5px; }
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
                    <li class="nav-item"><a class="nav-link active" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-lg-3 px-4" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Destinasi Wisata Wonogiri</h1>
            <p class="lead mb-5">Temukan informasi lokasi dan fasilitas wisata terbaik di Wonogiri</p>
            
            <div class="card p-3 shadow-lg mx-auto" style="max-width: 800px; border-radius: 15px;">
                <div class="row g-2">
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-lg border-0 bg-light" id="searchInput" placeholder="Cari destinasi atau lokasi (misal: Pantai)..." onkeyup="filterWisata()">
                    </div>
                    <div class="col-md-5">
                        <select class="form-select form-select-lg border-0 bg-light" id="filterFasilitas" onchange="filterWisata()">
                            <option value="semua">Semua Kategori</option>
                            <option value="parkir">Parkir</option>
                            <option value="pantai">Pantai dan Air</option>
                            <option value="camping">Area Camping</option>
                            <option value="spot-foto">Spot Foto</option>
                            <option value="waduk">Waduk</option>
                            <option value="kuliner">Kuliner</option>
                            <option value="sejarah">Sejarah</option>
                            <option value="edukasi">Edukasi</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-5">

        <h3 class="fw-bold mb-4 border-start border-primary border-4 ps-3" style="color: #112a46;">🗺️ Peta Lokasi Wonogiri</h3>
        <div class="card shadow-sm border-0 mb-5" style="border-radius: 15px; overflow: hidden;">
            <iframe src="https://maps.google.com/maps?q=Wonogiri&t=&z=10&ie=UTF8&iwloc=&output=embed" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <h3 class="fw-bold mb-4 border-start border-primary border-4 ps-3" style="color: #112a46;">🌴 Daftar Tempat Wisata</h3>

        <div class="row g-4" id="wisataGrid">
            
            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir perahu kuliner spot-foto waduk">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://asset.kompas.com/crops/c77BE3vztV_nZbuGYC9o8g2zK_E=/0x0:0x0/750x500/data/photo/2024/01/27/65b5229440479.jpg" class="card-img-top" alt="Waduk Gajah Mungkur">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Waduk Gajah Mungkur</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Waduk seluas 8.800 hektar dengan panorama indah, taman satwa, waterboom, dan kuliner ikan bakar, Jembatan kaca. Sewa perahu tersedia.</p>
                        <div>
                            <span class="badge badge-fasilitas">Perahu</span> <span class="badge badge-fasilitas">Kuliner</span> <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Sendang</small>
                            <a href="https://www.google.com/maps/search/Waduk+Gajah+Mungkur+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir pantai camping kuliner">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://ik.imagekit.io/tvlk/blog/2024/07/shutterstock_2487276609.jpg" class="card-img-top" alt="Pantai Nampu">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Pantai Nampu</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Pantai berpasir putih dengan bukit hijau di sekelilingnya. Cocok untuk bermain karang saat surut dan aktivitas camping.</p>
                        <div>
                            <span class="badge badge-fasilitas">Pantai</span> <span class="badge badge-fasilitas">Camping</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Paranggupito</small>
                            <a href="https://www.google.com/maps/search/Pantai+Nampu+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir kuliner spot-foto penginapan">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://blue.kumparan.com/image/upload/fl_progressive,fl_lossy,c_fill,f_auto,q_auto:best,w_640/v1604890431/uxkq0uqkfawdfm2xyage.jpg" class="card-img-top" alt="Kitagawa Pesona Bali">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Kitagawa Pesona Bali</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Restoran bernuansa Desa Penglipuran Bali. Terdapat gapura, patung penari, dan villa bergaya Bali untuk menginap.</p>
                        <div>
                            <span class="badge badge-fasilitas">Kuliner</span> <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Sidoharjo</small>
                            <a href="https://www.google.com/maps/search/Kitagawa+Pesona+Bali+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir kuliner spot-foto air">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://static.promediateknologi.id/crop/0x0:0x0/0x0/webp/photo/p2/220/2025/01/20/Screenshot_20250120_072625_cominstagramandroid_edit_26756046801875-3829054299.jpg" class="card-img-top" alt="Goa Resi">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Goa Resi</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Wisata bukit kekinian dengan Goa, Taman Puncak, Ailabay Waterpark, dan Askara Bhumi Cafe yang sangat Instagramable.</p>
                        <div>
                            <span class="badge badge-fasilitas">Spot Foto</span> <span class="badge badge-fasilitas">Kuliner</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Bulukerto</small>
                            <a href="https://www.google.com/maps/search/Goa+Resi+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir kuliner spot-foto air">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://asset.kompas.com/crops/Q2f3YJIMaTYbVgW-Xn0xWPhIXmg=/0x0:1650x1100/1200x800/data/photo/2021/06/19/60cd58ba77053.jpg" class="card-img-top" alt="Soko Langit Wonogiri">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Soko Langit</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Berenang pada ketinggian 1000 mdpl dengan suasana asri pegunungan dan dilengkapi wahana outbound dan cafe.</p>
                        <div>
                            <span class="badge badge-fasilitas">Kolam</span> <span class="badge badge-fasilitas">Outbound</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Bulukerto</small>
                            <a href="https://www.google.com/maps/search/Soko+Langit+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir spot-foto kuliner">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://imgcdn.espos.id/@espos/images/2025/01/20250110190022-1000858975.jpg?quality=60" class="card-img-top" alt="Waduk Pidekso">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Waduk Pidekso</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Waduk baru yang diresmikan 2021, mempunyai menara pandang cantik dan Pasar di sekitarnya yang menjual kuliner khas.</p>
                        <div>
                            <span class="badge badge-fasilitas">Spot Foto</span> <span class="badge badge-fasilitas">Kuliner</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Giriwoyo</small>
                            <a href="https://www.google.com/maps/search/Waduk+Pidekso+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir pantai spot-foto">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://static.promediateknologi.id/crop/0x0:0x0/1200x600/webp/photo/p1/850/2024/07/13/Screenshot_2024-07-13-22-57-48-97-01-303325130.jpeg" class="card-img-top" alt="Air Terjun Girimanik">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Air Terjun Girimanik</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Wisata air terjun di kawasan pegunungan dengan udara sejuk dan pemandangan hijau yang menyegarkan mata. Sangat cocok untuk healing.</p>
                        <div>
                            <span class="badge badge-fasilitas">Pantai dan Air</span> <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Slogohimo</small>
                            <a href="https://www.google.com/maps/search/Air+Terjun+Girimanik+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir waduk spot-foto">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://www.solotrust.com/foto_berita/images/Candi-Muncar.jpg" class="card-img-top" alt="Candi Muncar">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Candi Muncar</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Telaga atau bendungan di lereng Pegunungan Lawu Selatan. Punya suasana tenang, asri, dengan udara sejuk pegunungan.</p>
                        <div>
                            <span class="badge badge-fasilitas">Waduk</span> <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Girimarto</small>
                            <a href="https://www.google.com/maps/search/Candi+Muncar+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir pantai spot-foto">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://awsimages.detik.net.id/community/media/visual/2023/12/29/pantai-klotok-wonogiri_169.jpeg?w=1200" class="card-img-top" alt="Pantai Klotok">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Pantai Klotok</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Pantai yang terkenal dan lokasinya masih relatif sepi bikin kamu bisa menikmati keindahan pantai dengan privat.</p>
                        <div>
                            <span class="badge badge-fasilitas">Pantai dan Air</span> <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Paranggupito</small>
                            <a href="https://www.google.com/maps/search/Pantai+Klotok+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir spot-foto">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://static.promediateknologi.id/crop/0x166:1080x1229/1200x800/webp/photo/p1/867/2023/12/05/Goa-Putri-Kencono-2-3204882473.jpeg" class="card-img-top" alt="Goa Putri Kencono">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Goa Putri Kencono</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Goa dengan formasi stalaktit dan stalagmit yang cantik banget.</p>
                        <div>
                            <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Pracimantoro</small>
                            <a href="https://www.google.com/maps/search/Goa+Putri+Kencono+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir waduk pantai spot-foto">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSeo8L9c1CBWJElRFg09HhY9AdTLBMzUrp8uQ&s" class="card-img-top" alt="Telaga Claket">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Telaga Claket</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Sering disebut miniatur Ranu Kumbolo. Area danau di lereng bukit yang mempunyai pemandangan sangat menawan.</p>
                        <div>
                            <span class="badge badge-fasilitas">Waduk</span> <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Selogiri</small>
                            <a href="https://www.google.com/maps/search/Telaga+Claket+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir pantai">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQIm8ejCq6eaVSCJNtZpr-byc2Z9CdCvHjSDw&s" class="card-img-top" alt="Pantai Karang Payung">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Pantai Karang Payung</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Pantai tersembunyi dengan pasir putih dan tebing karang besar. Suasana sangat sepi dan alami.</p>
                        <div>
                            <span class="badge badge-fasilitas">Pantai</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Paranggupito</small>
                            <a href="https://www.google.com/maps/search/Pantai+Karang+Payung+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir camping spot-foto">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9LY5k9IOIK0AMBwOK9LtDc0Y6J3mIAlaMtQ&s" class="card-img-top" alt="Bukit Cumbri">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Bukit Cumbri</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Destinasi favorit melihat sunrise dengan panorama lautan awan. Pendakian yang cocok untuk camping pemula.</p>
                        <div>
                            <span class="badge badge-fasilitas">Camping</span> <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Purwantoro</small>
                            <a href="https://www.google.com/maps/search/Bukit+Cumbri+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir edukasi spot-foto">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://diswaysolo.id/wp-content/uploads/2025/02/1733881785_b9ce569bf34a43ba66ae.jpg" class="card-img-top" alt="Istana Parnaraya">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Istana Parnaraya</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Replika Istana Negara yang menyimpan koleksi seni dan kendaraan jadul. Spot foto unik ala tamu kepresidenan.</p>
                        <div>
                            <span class="badge badge-fasilitas">Edukasi</span> <span class="badge badge-fasilitas">Spot Foto</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Sidoharjo</small>
                            <a href="https://www.google.com/maps/search/Istana+Parnaraya+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wisata-card-wrapper" data-fasilitas="parkir spot-foto sejarah">
                <div class="card h-100 shadow-sm border-0 wisata-card" style="border-radius: 12px; overflow: hidden;">
                    <img src="https://assets-a1.kompasiana.com/items/album/2017/07/24/karst-59761f37880ecd5cb9547f82.jpg" class="card-img-top" alt="Museum Karst">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #112a46;">Museum Karst</h5>
                        <p class="card-text card-desc text-muted flex-grow-1" style="font-size: 14px;">Museum unik yang menyimpan koleksi batuan dari masa pra-sejarah. Destinasi wisata edukasi geologi terbaik.</p>
                        <div>
                            <span class="badge badge-fasilitas">Sejarah</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3 mt-3">
                            <small class="text-muted lokasi-text"><i class="fa-solid fa-location-dot text-danger"></i> Pracimantoro</small>
                            <a href="https://www.google.com/maps/search/Museum+Karst+Wonogiri" target="_blank" class="btn btn-outline-primary btn-sm">📍 Lihat Rute</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm border-0" style="background-color: #e8f0fe; border-radius: 15px;">
                    <div class="card-body p-4 text-center">
                        <h4 class="fw-bold mb-3" style="color: #1a73e8;">📝 Buku Tamu Wisatawan</h4>
                        <p class="text-muted mb-4">Silakan isi buku tamu dan tulis pesan Anda</p>
                        <form name="myForm" onsubmit="sambutPengunjung(event)" class="d-flex gap-2 justify-content-center">
                            <input type="text" id="nama_input" name="nama" class="form-control" placeholder="Masukkan nama Anda..." required style="max-width: 300px;">
                            <button type="submit" class="btn btn-primary px-4">Kirim</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <footer class="text-white text-center py-4 mt-5" style="background-color: #112a46;">
        <p class="mb-0">© 2026 Destinasi Wisata Wonogiri. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function sambutPengunjung(event) {
            event.preventDefault();
            var namaUser = document.forms["myForm"]["nama"].value;
            alert("Halo " + namaUser + "! Terima kasih sudah mengunjungi website Wisata Wonogiri. Selamat merencanakan liburanmu!");
            document.forms["myForm"].reset();
        }

        function filterWisata() {
            let searchInput = document.getElementById("searchInput").value.toLowerCase();
            let filterFasilitas = document.getElementById("filterFasilitas").value.toLowerCase();
            let wrappers = document.getElementsByClassName("wisata-card-wrapper");

            for (let i = 0; i < wrappers.length; i++) {
                let wrapper = wrappers[i];
                let title = wrapper.querySelector(".card-title").innerText.toLowerCase();
                let desc = wrapper.querySelector(".card-desc").innerText.toLowerCase();
                let lokasi = wrapper.querySelector(".lokasi-text").innerText.toLowerCase();
                let fasilitas = wrapper.getAttribute("data-fasilitas").toLowerCase();

                let matchSearch = title.includes(searchInput) || desc.includes(searchInput) || lokasi.includes(searchInput);
                let matchFilter = (filterFasilitas === "semua") || fasilitas.includes(filterFasilitas);

                if (matchSearch && matchFilter) {
                    wrapper.style.display = "block";
                } else {
                    wrapper.style.display = "none";
                }
            }
        }
    </script>
</body>
</html>