<?= $this->include('layouts/navbar'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak MyBlog</title>
  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/girly.css') ?>">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<section class="hero-section">
  <div class="container">
    <h1 class="hero-title">Kontak <span>MyBlog</span> 💗</h1>
    <p class="hero-text">Hubungi kami melalui form di bawah, kami akan membalas secepatnya.</p>
  </div>
</section>

<section class="content-section my-5">
  <div class="container">
    <form action="<?= base_url('/contact/send') ?>" method="POST" class="contact-form">
      <?= csrf_field() ?>
      <input type="text" class="form-control mb-3" name="name" placeholder="Nama Lengkap" required>
      <input type="email" class="form-control mb-3" name="email" placeholder="Email" required>
      <input type="text" class="form-control mb-3" name="subject" placeholder="Subjek" required>
      <textarea class="form-control mb-3" name="message" placeholder="Pesanmu..." rows="5" required></textarea>
      <div class="text-center">
        <button type="submit" class="btn-main">Kirim Pesan ✨</button>
      </div>
    </form>
  </div>
</section>

<footer>&copy; <?= date('Y') ?> MyBlog - selalu siap mendengar cerita kamu.</footer>

<!-- Toast Notifikasi -->
<div class="toast-container">
<?php if(session()->getFlashdata('success')): ?>
  <div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body"><?= session()->getFlashdata('success') ?></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
  <div class="toast align-items-center text-bg-danger border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body"><?= session()->getFlashdata('error') ?></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
<?php endif; ?>
</div>

<script src="<?= base_url('js/jquery.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
<script>
window.addEventListener('DOMContentLoaded', () => {
  const toastEl = document.querySelector('.toast');
  if (toastEl && window.bootstrap) {
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
  }
});
</script>
</body>
</html>

