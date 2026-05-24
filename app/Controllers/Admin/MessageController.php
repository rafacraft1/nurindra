<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MessageModel;

class MessageController extends BaseController
{
    protected MessageModel $messageModel;

    public function __construct()
    {
        $this->messageModel = new MessageModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Pesan Masuk | DevPanel',
            'messages' => $this->messageModel->orderBy('created_at', 'DESC')->findAll()
        ];

        return view('admin/message/index', $data);
    }

    public function read(int $id)
    {
        $message = $this->messageModel->find($id);

        if ($message) {
            // Tandai pesan sebagai sudah dibaca (is_read = 1)
            if ($message['is_read'] == 0) {
                $this->messageModel->update($id, ['is_read' => 1]);
            }

            $data = [
                'title'   => 'Detail Pesan | DevPanel',
                'message' => $this->messageModel->find($id) // Ambil ulang data terbaru
            ];

            return view('admin/message/read', $data);
        }

        return redirect()->to('/admin/message');
    }

    public function delete(int $id)
    {
        if ($this->messageModel->find($id)) {
            $this->messageModel->delete($id);
        }
        return redirect()->to('/admin/message');
    }
}
