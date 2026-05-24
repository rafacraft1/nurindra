<?php

/**
 * @var array $portfolio
 */
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Edit Portofolio</h2>
        <p class="text-slate-400 text-sm mt-1">Ubah detail proyek Anda.</p>
    </div>
    <a href="<?= base_url('admin/portfolio') ?>" class="bg-slate-800 hover:bg-slate-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali
    </a>
</div>

<div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 md:p-8">
    <form action="<?= base_url('admin/portfolio/update/' . $portfolio['id']) ?>" method="POST" enctype="multipart/form-data" class="space-y-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Judul Proyek</label>
                <input type="text" name="title" value="<?= esc($portfolio['title']) ?>" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Platform</label>
                <select name="platform" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors">
                    <option value="Web" <?= $portfolio['platform'] == 'Web' ? 'selected' : '' ?>>Web Application</option>
                    <option value="Android" <?= $portfolio['platform'] == 'Android' ? 'selected' : '' ?>>Android App (Flutter)</option>
                    <option value="Hybrid" <?= $portfolio['platform'] == 'Hybrid' ? 'selected' : '' ?>>Hybrid (Web & Mobile)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Tech Stack (Pisahkan dengan koma)</label>
            <input type="text" name="tech_stack" value="<?= esc(implode(', ', $portfolio['tech_stack'] ?? [])) ?>" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Deskripsi Proyek</label>
            <textarea name="description" rows="5" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors"><?= esc($portfolio['description']) ?></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">URL Live Demo / Play Store</label>
                <input type="url" name="project_url" value="<?= esc($portfolio['project_url']) ?>" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Ganti Gambar Cover (Kosongkan jika tidak diubah)</label>
                <input type="file" name="cover_image" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-slate-800 file:text-brand hover:file:bg-slate-700 transition-colors cursor-pointer">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="bg-brand hover:bg-lime-400 text-slate-900 font-bold px-6 py-3 rounded-lg transition-colors">
                Perbarui Proyek
            </button>
        </div>

    </form>
</div>

<?= $this->endSection() ?>