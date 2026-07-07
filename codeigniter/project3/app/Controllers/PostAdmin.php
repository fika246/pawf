<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class PostAdmin extends Controller
{
    private function requireAdmin()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }
        return null;
    }

    public function create()
    {
        if ($resp = $this->requireAdmin()) return $resp;
        return view('admin/admin_post_create');
    }

    public function store()
    {
        if ($resp = $this->requireAdmin()) return $resp;

        // Demo saja: simpan ke session flash, karena model/database belum dihubungkan.
        $status = $this->request->getPost('status') ?? 'draft';
        $title = $this->request->getPost('title') ?? '';

        session()->setFlashdata('success', 'Post tersimpan sebagai ' . $status . ' ✨ (demo)');
        return redirect()->to(base_url('admin/post'));
    }

    public function edit($id = null)
    {
        if ($resp = $this->requireAdmin()) return $resp;

        // Demo: tidak mengambil dari DB
        $post = [
            'id' => $id,
            'title' => 'Demo title #' . $id,
            'content' => '',
            'status' => 'draft',
        ];

        return view('admin/admin_post_update', ['post' => $post]);
    }

    public function update($id = null)
    {
        if ($resp = $this->requireAdmin()) return $resp;
        session()->setFlashdata('success', 'Post diperbarui ✨ (demo)');
        return redirect()->to(base_url('admin/post'));
    }

    public function delete($id = null)
    {
        if ($resp = $this->requireAdmin()) return $resp;
        session()->setFlashdata('success', 'Post dihapus ✨ (demo)');
        return redirect()->to(base_url('admin/post'));
    }

    public function preview($id = null)
    {
        // preview publik, tetap butuh admin login di halaman preview internal
        if ($resp = $this->requireAdmin()) return $resp;
        return redirect()->to(base_url('post'));
    }

    public function setting()
    {
        if ($resp = $this->requireAdmin()) return $resp;
        return view('admin/admin_post_list', ['posts' => []]);
    }

    public function login()
    {
        if ($this->request->getMethod() === 'post') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            if ($email === 'nahyuck30@gmail.com' && $password === '123456789') {
                session()->set('isLoggedIn', true);
                session()->setFlashdata('success', 'Login berhasil!');
                return redirect()->to(base_url('admin/post'));
            }

            session()->setFlashdata('error', 'Email/username atau password salah');
            return redirect()->to(base_url('login'));
        }

        return view('admin/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }

    // Contoh halaman admin post
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $posts = [
            ['id' => 4, 'title' => 'Memulai Perjalanan Belajar CodeIgniter', 'status' => 'draft', 'created_at' => '2026-04-17 23:00:01'],
            ['id' => 5, 'title' => 'Belajar dari Hal Sederhana dalam Dunia Coding', 'status' => 'draft', 'created_at' => '2026-04-17 23:00:01'],
            ['id' => 6, 'title' => 'Membuat Tampilan Blog yang Lebih Nyaman Dilihat', 'status' => 'draft', 'created_at' => '2026-04-17 23:00:01'],
        ];

        return view('admin/admin_post_list', ['posts' => $posts]);
    }
}

