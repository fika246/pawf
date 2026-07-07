# TODO

- [x] Perbaiki parse error/struktur rusak di `app/Controllers/PostAdmin.php`.

- [x] Rapikan routing admin supaya tidak bentrok filter Myth:Auth `login` (ubah `app/Config/Routes.php` grup `admin` tidak memakai filter `login`).

- [x] Hapus `<style>` inline duplikat dari view publik (home/post/post_detail/about/contact/faqs) agar konsisten pakai `public/css/girly.css`.


- [ ] Pastikan layout/title/doctype konsisten (tidak dobel HTML tags) jika ada.

- [x] Pulihkan konsistensi view publik agar memakai `layouts/navbar` + `public/css/girly.css` tanpa `<style>` inline.


- [ ] Jalankan `php -l` lagi untuk semua file PHP.

- [x] Jalankan smoke test route utama (/, /post, /faq, /contact, /admin/login).

