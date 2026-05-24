<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PortfolioModel;

class PortfolioController extends BaseController
{
    protected PortfolioModel $portfolioModel;

    public function __construct()
    {
        $this->portfolioModel = new PortfolioModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Manajemen Portofolio | DevPanel',
            'portfolios' => $this->portfolioModel->orderBy('id', 'DESC')->findAll()
        ];

        return view('admin/portfolio/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Portofolio | DevPanel'
        ];

        return view('admin/portfolio/create', $data);
    }

    public function store()
    {
        $fileCover = $this->request->getFile('cover_image');
        $coverName = 'default-cover.jpg';

        if ($fileCover && $fileCover->isValid() && !$fileCover->hasMoved()) {
            $coverName = $fileCover->getRandomName();
            $fileCover->move('uploads/portfolios', $coverName);
        }

        $techStackRaw = $this->request->getPost('tech_stack');
        $techStackArray = array_filter(array_map('trim', explode(',', $techStackRaw)));
        $title = $this->request->getPost('title');

        $this->portfolioModel->save([
            'title'       => $title,
            'slug'        => url_title($title, '-', true),
            'description' => $this->request->getPost('description'),
            'cover_image' => $coverName,
            'platform'    => $this->request->getPost('platform'),
            'project_url' => $this->request->getPost('project_url'),
            'tech_stack'  => $techStackArray,
            'gallery'     => []
        ]);

        return redirect()->to('/admin/portfolio');
    }

    // Type hint 'int' ditambahkan pada parameter $id
    public function edit(int $id)
    {
        $data = [
            'title'     => 'Edit Portofolio | DevPanel',
            'portfolio' => $this->portfolioModel->find($id)
        ];

        if (empty($data['portfolio'])) {
            return redirect()->to('/admin/portfolio');
        }

        return view('admin/portfolio/edit', $data);
    }

    // Type hint 'int' ditambahkan pada parameter $id
    public function update(int $id)
    {
        $portfolio = $this->portfolioModel->find($id);
        $fileCover = $this->request->getFile('cover_image');
        $coverName = $portfolio['cover_image'];

        if ($fileCover && $fileCover->isValid() && !$fileCover->hasMoved()) {
            $coverName = $fileCover->getRandomName();
            $fileCover->move('uploads/portfolios', $coverName);

            if ($portfolio['cover_image'] != 'default-cover.jpg' && file_exists('uploads/portfolios/' . $portfolio['cover_image'])) {
                unlink('uploads/portfolios/' . $portfolio['cover_image']);
            }
        }

        $techStackRaw = $this->request->getPost('tech_stack');
        $techStackArray = array_filter(array_map('trim', explode(',', $techStackRaw)));
        $title = $this->request->getPost('title');

        $this->portfolioModel->update($id, [
            'title'       => $title,
            'slug'        => url_title($title, '-', true),
            'description' => $this->request->getPost('description'),
            'cover_image' => $coverName,
            'platform'    => $this->request->getPost('platform'),
            'project_url' => $this->request->getPost('project_url'),
            'tech_stack'  => $techStackArray
        ]);

        return redirect()->to('/admin/portfolio');
    }

    // Type hint 'int' ditambahkan pada parameter $id
    public function delete(int $id)
    {
        $portfolio = $this->portfolioModel->find($id);

        if ($portfolio) {
            if ($portfolio['cover_image'] != 'default-cover.jpg' && file_exists('uploads/portfolios/' . $portfolio['cover_image'])) {
                unlink('uploads/portfolios/' . $portfolio['cover_image']);
            }
            $this->portfolioModel->delete($id);
        }

        return redirect()->to('/admin/portfolio');
    }
}
