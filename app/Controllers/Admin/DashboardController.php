<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PortfolioModel;
use App\Models\MessageModel;
use App\Models\ServiceModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $portfolioModel = new PortfolioModel();
        $messageModel   = new MessageModel();
        $serviceModel   = new ServiceModel();

        $data = [
            'title'          => 'Dashboard | DevPanel',
            'totalPortfolio' => $portfolioModel->countAllResults(),
            'totalUnread'    => $messageModel->where('is_read', 0)->countAllResults(),
            'totalService'   => $serviceModel->countAllResults(),
            'recentMessages' => $messageModel->orderBy('created_at', 'DESC')->findAll(5) // Batasi 5 pesan terakhir
        ];

        return view('admin/dashboard', $data);
    }
}
