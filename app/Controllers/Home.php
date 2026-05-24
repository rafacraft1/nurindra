<?php

namespace App\Controllers;

use App\Models\PortfolioModel;
use App\Models\MessageModel;

class Home extends BaseController
{
    public function index()
    {
        $portfolioModel = new PortfolioModel();

        $data = [
            'title'      => 'DevStudio | Solusi Web & Mobile',
            // Mengambil 4 portofolio terbaru untuk ditampilkan di beranda
            'portfolios' => $portfolioModel->orderBy('id', 'DESC')->findAll(4)
        ];

        return view('home', $data);
    }

    public function storeMessage()
    {
        $messageModel = new MessageModel();

        $messageModel->save([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'content' => $this->request->getPost('content'),
            'is_read' => 0
        ]);

        // Set flashdata untuk notifikasi sukses di front-end
        session()->setFlashdata('success_message', 'Pesan Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.');

        return redirect()->to('/#kontak');
    }
}
