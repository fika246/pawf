<?= $this->include('layouts/navbar'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang MyBlog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('css/girly.css') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>

<section class="content-section">
  <div class="container">
    <h2 class="section-title">Tentang Blog</h2>

    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div class="feature-card h-100">
          <div class="icon-box">01</div>
          <h5>Tentang Blog Ini</h5>
          <p>Ruang kecil untuk menyimpan cerita, catatan belajar, dan pengalaman membangun website secara ringan.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="feature-card h-100">
          <div class="icon-box">02</div>
          <h5>Apa yang Dibagikan</h5>
          <p>Tulisan ringan tentang PHP, CSS, JS, dan proses membuat tampilan website yang nyaman dilihat.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="feature-card h-100">
          <div class="icon-box">03</div>
          <h5>Tujuan Blog</h5>
          <p>Memberi tempat nyaman untuk belajar, berbagi pengalaman, dan mendokumentasikan proses belajar coding.</p>
        </div>
      </div>
    </div>

    <footer>
      &copy; <?= date('Y') ?> MyBlog - ruang kecil untuk belajar, menulis, dan berkembang.
    </footer>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

