<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Japibah</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('image/logo1.jpg') }}">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  {{-- css --}}
  <link rel="stylesheet" href="{{asset('css/style.css')}}">

  <style>
    /* Navbar transparan */
    .navbar {
      background-color: transparent !important;
      position: absolute;
      width: 100%;
      z-index: 1000;
    }
    /* Warna teks navbar putih biar kontras di background */
    .navbar .nav-link,
    .navbar .navbar-brand {
      color: white !important;
    }
    /* Hover efek */
    .navbar .nav-link:hover {
      color: #ff1010 !important;
    }
    /* Agar body punya background biar kelihatan transparannya */
    header {
      height: 100vh;
      background: url('{{asset('image/bg1.jpg')}}') no-repeat center center/cover;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{asset('image/logo2.png')}}" alt="Logo JAPIBAH">
    </a>
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{asset('image/logo3.png')}}" alt="Logo JAPIBAH">
    </a>
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{asset('image/logo5-removebg-preview.png')}}" alt="Logo JAPIBAH">
    </a>
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{asset('image/logo4.png')}}" alt="Logo JAPIBAH">
    </a>
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{asset('image/logo1.jpg')}}" alt="Logo JAPIBAH">
      JAPIBAH
    </a>
      <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
<section class="hero-section d-flex align-items-center">
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <div class="col-lg-6">
      <div class="accent-line"></div>
      <h1 class="fw-bold display-4">
        <span class="gradient-text">Mengapa Harus</span><br>JAPIBAH
      </h1>
      <p class="lead text-light">
        Jasa Pelayanan Inseminasi Buatan Ayam Hias
      </p>
        <a href="https://wa.me/6283862404442?text={{ urlencode('Saya mau beli ayam hias kak') }}" target="_blank" class="btn btn-danger btn-lg rounded-pill px-4 py-2 fw-semibold text-dark"> BELI SEKARANG </a>
    </div>
  </div>
</section>

{{--  --}}
<div class="container py-5">
    <div class="row g-4 justify-content-center">
        
        <div class="col-6 col-sm-3">
            <a href="#informasi" class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-info-lg"></i>
                </div>
                <div class="feature-title">Info</div>
            </a>
        </div>

        <div class="col-6 col-sm-3">
            <a href="#informasi" class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-newspaper"></i>
                </div>
                <div class="feature-title">Berita</div>
            </a>
        </div>

        <div class="col-6 col-sm-3">
            <a href="#team" class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <div class="feature-title">Struktur</div>
            </a>
        </div>

        <div class="col-6 col-sm-3">
            <a href="#kontak" class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <div class="feature-title">Lokasi</div>
            </a>
        </div>

    </div>
</div>


{{-- tentang --}}
<section id="tentang" class="py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      
      <!-- Gambar -->
      <div class="col-md-6">
        <div class="image-wrapper position-relative text-center">
          <div class="circle-bg"></div>
          <img src="{{ asset('image/logo1.jpg') }}" 
               alt="Japibah"
               class="img-fluid rounded shadow">
        </div>
      </div>

      <!-- Teks -->
      <div class="col-md-6">
        <h2 class="fw-bold">
          Tentang <span class="text-danger">JAPIBAH</span>
        </h2>
        <p>
          JAPIBAH adalah singkatan dari Jasa Pelayanan Inseminasi Buatan Ayam Hias. 
          Kami hadir untuk membantu para pecinta dan peternak ayam hias dalam meningkatkan 
          kualitas keturunan melalui metode inseminasi buatan (IB).
        </p>
        <p>
          Dengan tenaga berpengalaman dan prosedur higienis, JAPIBAH siap memberikan 
          layanan profesional langsung ke lokasi Anda.
        </p>
      </div>
    </div>

    <!-- Makna Logo -->
    <div class="row mt-5">
      <div class="col-12">
        <h3 class="fw-bold text-center mb-4">Makna Logo JAPIBAH</h3>
      </div>

      <div class="col-md-6 mb-3">
        <div class="p-3 bg-light rounded shadow-sm h-100">
          <h5 class="fw-bold text-danger">1. Bentuk Telur</h5>
          <p>Melambangkan awal kehidupan, proses reproduksi, dan hasil dari inseminasi buatan yang berkualitas. Telur juga menjadi simbol keberhasilan layanan kami dalam membantu menghasilkan anakan unggul.</p>
        </div>
      </div>

      <div class="col-md-6 mb-3">
        <div class="p-3 bg-light rounded shadow-sm h-100">
          <h5 class="fw-bold text-danger">2. Silhouette Ayam Hias</h5>
          <p>Menggambarkan fokus utama JAPIBAH, yaitu pelayanan inseminasi khusus untuk ayam hias seperti serama, pelung, brahma, dan lainnya. Bentuknya tegas namun elegan, mencerminkan kualitas dan estetika ayam hias yang menjadi kebanggaan pelanggan.</p>
        </div>
      </div>

      <div class="col-md-6 mb-3">
        <div class="p-3 bg-light rounded shadow-sm h-100">
          <h5 class="fw-bold text-danger">3. Warna Merah</h5>
          <p>Memberikan kesan energi, semangat, dan keberanian. Warna ini juga identik dengan kesehatan dan vitalitas, sesuai dengan tujuan kami menjaga kualitas genetik ayam hias.</p>
        </div>
      </div>

      <div class="col-md-6 mb-3">
        <div class="p-3 bg-light rounded shadow-sm h-100">
          <h5 class="fw-bold text-danger">4. Tipografi Tegas & Modern</h5>
          <p>Nama "JAPIBAH" ditulis dengan huruf tebal agar mudah diingat, sedangkan keterangan di bawahnya menjelaskan kepanjangan singkatan secara jelas untuk membangun kepercayaan calon pelanggan.</p>
        </div>
      </div>

      <div class="col-12 mt-3">
        <div class="p-4 bg-danger text-white rounded shadow-sm text-center">
          <h5 class="fw-bold">Makna Keseluruhan</h5>
          <p class="mb-0">Logo JAPIBAH mencerminkan komitmen kami untuk memberikan layanan inseminasi buatan ayam hias yang profesional, aman, dan menghasilkan keturunan unggul, dengan simbol-simbol yang merepresentasikan kehidupan, kualitas, dan semangat.</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- tambahan --}}
<section class="cta-section text-center">
  <div class="container">
    <div class="mx-auto animate-slide" style="max-width: 500px;">
      <h2 class="h1 mb-4">
        Siap Memulai Perjalanan Anda di Japibah?
      </h2>
      <p class="lead mb-4">
        Kami siap membantu Anda — 
        <span class="fw-semibold text-decoration-underline"></span> 
        Daftar Sekarang Juga.
      </p>
        <a href="https://wa.me/6283862404442?text={{ urlencode('Saya mau beli ayam hias kak') }}" target="_blank" class="btn btn-light btn-lg rounded-pill px-4 py-2 fw-semibold text-dark"> BELI SEKARANG </a>
    </div>
  </div>
</section>

{{-- team --}}
<section class="team-section py-5">
  <div class="container">

    <!-- Mentor Card Vertikal -->
    <div class="row justify-content-center mb-5">
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-lg h-100 mentor-card">
                <div style="background-image: url('{{ asset('image/5.jpg') }}');
                            background-size: contain;
                            background-position: center;
                            background-repeat: no-repeat;
                            background-color: #f8f9fa;
                            height: 300px;">
                </div>    
          <div class="card-body text-center">
            <h4 class="fw-bold">Dr. drh. Nurul Humaidah, M.Kes</h4>
            <p class="text-muted mb-2">Mentor Utama</p>
            <p class="small text-secondary">
              Seorang mentor berpengalaman yang membimbing tim dengan visi, strategi, dan inspirasi untuk mencapai tujuan.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Anggota Tim -->
    <div class="row mb-4">
      <!-- Card 1 -->
      <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm team-card h-100">
          <div class="row g-0 align-items-center">
            <div class="col-5">
              <div class="image-card">
                <img src="{{asset('image/4.jpg')}}" class="img-fluid rounded" alt="Foto 1">
              </div>
            </div>
            <div class="col-7">
              <div class="card-body">
                <h5 class="card-title fw-bold">Nazaretha Dimitri</h5>
                <p class="text-muted mb-2">KETUA</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm team-card h-100">
          <div class="row g-0 align-items-center flex-row-reverse">
            <div class="col-5">
              <div class="image-card">
                <img src="{{asset('image/1.jpg')}}" class="img-fluid rounded" alt="Foto 2">
              </div>
            </div>
            <div class="col-7">
              <div class="card-body">
                <h5 class="card-title fw-bold"> A. Mafatikhul Romadlon</h5>
                <p class="text-muted mb-2">SEKERTARIS</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm team-card h-100">
          <div class="row g-0 align-items-center">
            <div class="col-5">
              <div class="image-card">
                <img src="{{asset('image/3.jpg')}}" class="img-fluid rounded" alt="Foto 3">
              </div>
            </div>
            <div class="col-7">
              <div class="card-body">
                <h5 class="card-title fw-bold">M. Yusril Al Farizi</h5>
                <p class="text-muted mb-2">MARKETING</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm team-card h-100">
          <div class="row g-0 align-items-center flex-row-reverse">
            <div class="col-5">
              <div class="image-card">
                <img src="{{asset('image/2.jpg')}}" class="img-fluid rounded" alt="Foto 4">
              </div>
            </div>
            <div class="col-7">
              <div class="card-body">
                <h5 class="card-title fw-bold">M. Irgi Ferdiansyah</h5>
                <p class="text-muted mb-2">INSEMINATOR</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- galeri --}}
<section id="galeri" class="py-5">
  <div class="container">
    <!-- Galeri -->
    <h2 class="text-center mb-4 fw-bold">Galeri Kegiatan</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="gallery-card">
          <img src="{{ asset('image/bg2.jpg') }}" class="img-fluid" alt="Gallery 1">
        </div>
      </div>
      <div class="col-md-4">
        <div class="gallery-card">
          <img src="{{ asset('image/bg3.jpg') }}" class="img-fluid" alt="Gallery 2">
        </div>
      </div>
      <div class="col-md-4">
        <div class="gallery-card">
          <img src="{{ asset('image/bg4.jpg') }}" class="img-fluid" alt="Gallery 3">
        </div>
      </div>
    </div>
  </div>
</section>

{{-- informasi --}}
<section id="informasi" class="py-5">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Informasi Terbaru</h2>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="info-box">
          <div class="info-icon">
            <i class="bi bi-info-circle"></i>
          </div>
          <h4 class="fw-bold mb-3">JAPIBAH</h4>

          <p>
            <strong>JAPIBAH</strong> adalah singkatan dari
            <em>Jasa Pelayanan Inseminasi Buatan Ayam Hias</em>.  
            Kami hadir untuk membantu para pecinta dan peternak ayam hias dalam meningkatkan kualitas keturunan
            melalui metode inseminasi buatan (IB).
          </p>

          <p>
            Dengan tenaga yang berpengalaman dan prosedur yang higienis, JAPIBAH siap memberikan layanan profesional
            langsung ke lokasi Anda.
          </p>

          <h5 class="fw-bold mt-4">Kami melayani berbagai jenis ayam hias seperti:</h5>
          <ul>
            <li>Ayam Serama</li>
            <li>Ayam Kate</li>
            <li>Ayam Pelung</li>
            <li>Ayam Brahma</li>
            <li>dan lainnya!</li>
          </ul>

          <h5 class="fw-bold mt-4">Tujuan Kami</h5>
          <p>
            Meningkatkan kualitas genetik ayam hias Anda, menjaga kesehatan indukan,
            dan membantu Anda mencetak anakan unggul!
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- kontak --}}
<section id="kontak" class="contact-section">
  <div class="container">
    <div class="row g-4">
      
      <!-- Form -->
      <div class="col-md-6">
        <div class="contact-form">
          <h3 class="mb-4">Hubungi Kami</h3>
          <form>
            <div class="mb-3">
              <label for="name" class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" placeholder="Masukkan email Anda">
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Pesan</label>
              <textarea class="form-control" id="message" rows="4" placeholder="Tulis pesan Anda..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary px-4">Kirim Pesan</button>
          </form>
        </div>
      </div>

      <!-- Maps -->
      <div class="col-md-6">
<iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3950.179644759652!2d112.6540350750082!3d-8.083153991945203!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zOMKwMDQnNTkuNCJTIDExMsKwMzknMjMuOCJF!5e0!3m2!1sid!2sid!4v1755258389737!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

    </div>
  </div>
</section>

{{-- footer --}}
<footer id="footer" class="bg-danger text-dark py-5">
  <div class="container">
    <div class="row text-center text-md-start">

      <!-- Logo dan Deskripsi -->
      <div class="col-md-3 mb-4">
        <img src="{{ asset('image/logo1.jpg') }}" alt="Logo" class="img-fluid mb-2" style="max-height: 100px;">
        <p class="small mb-0">Japibah</p>
      </div>

      <!-- Lokasi -->
      <div class="col-md-3 mb-4">
        <h6 class="fw-bold mb-2">Lokasi</h6>
        <p class="small mb-0">
            Kasembon, Kabupaten Malang, Jawa Timur
        </p>
      </div>

      <!-- Menu Fakultas Ekonomi -->
      <div class="col-md-3 mb-4">
        <h6 class="fw-bold mb-2">Japibah</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="/" class="text-dark text-decoration-none">Home</a></li>
          <li><a href="#tentang" class="text-dark text-decoration-none">About</a></li>
          <li><a href="#kontak" class="text-dark text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Newsletter & Sosmed -->
      <div class="col-md-3 mb-4">
        <h6 class="fw-bold mb-2">Ikuti Perkembangan</h6>
        <div>
          <a href="https://www.instagram.com/japibah" 
             target="_blank" class="text-dark fs-5 me-2">
            <i class="bi bi-instagram"></i>
          </a>
        </div>
      </div>

    </div>

    <hr>
    <p class="text-center small mb-0">Japibah © 2025. All rights reserved.</p>
  </div>
</footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
