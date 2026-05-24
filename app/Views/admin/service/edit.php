<?php

/**
 * @var array $service
 */
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Edit Layanan</h2>
        <p class="text-slate-400 text-sm mt-1">Ubah data layanan yang sudah ada.</p>
    </div>
    <a href="<?= base_url('admin/service') ?>" class="bg-slate-800 hover:bg-slate-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali
    </a>
</div>

<div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 md:p-8">
    <form action="<?= base_url('admin/service/update/' . $service['id']) ?>" method="POST" class="space-y-6">

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Nama Layanan</label>
            <input type="text" name="title" value="<?= esc($service['title']) ?>" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Ikon (Kode SVG)</label>
            <textarea name="icon" rows="3" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors"><?= esc($service['icon']) ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Deskripsi Layanan</label>
            <textarea name="description" rows="4" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors"><?= esc($service['description']) ?></textarea>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="bg-brand hover:bg-lime-400 text-slate-900 font-bold px-6 py-3 rounded-lg transition-colors">
                Perbarui Layanan
            </button>
        </div>

    </form>
</div>

<?= $this->endSection() ?>