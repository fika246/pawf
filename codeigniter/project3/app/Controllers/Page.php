<?php

namespace App\Controllers;

class Page extends BaseController
{
    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact()
    {
        $data = $this->request->getPost();
        // bisa ditambah logic kirim email
        return redirect()->to('/contact')->with('success', 'Pesan berhasil dikirim!');
    }
}