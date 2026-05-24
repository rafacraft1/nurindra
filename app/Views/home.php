<?php

/**
 * @var array $portfolios
 * @var array $services
 * @var array $settings
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="relative pt-40 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-brand/20 blur-[120px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl leading-tight">
                Membangun Ekosistem Digital <span class="text-brand">Masa Depan</span>
            </h1>
            <p class="mt-6 text-base text-slate-400 sm:text-lg md:text-xl">
                Kami adalah ahli di bidang pengembangan Website performa tinggi dan aplikasi Android modern menggunakan arsitektur CodeIgniter 4, Tailwind CSS, dan Flutter.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                <a href="#portofolio" class="px-8 py-3.5 border border-transparent text-base font-bold rounded-lg text-slate-900 bg-brand hover:bg-lime-400 transition-colors">
                    Lihat Portofolio
                </a>
                <a href="#kontak" class="px-8 py-3.5 border border-slate-700 text-base font-medium rounded-lg text-white hover:bg-slate-800 transition-colors">
                    Konsultasi Proyek
                </a>
            </div>
        </div>
    </div>
</section>

<section id="layanan" class="py-20 bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-white sm:text-4xl">Layanan <span class="text-brand">Unggulan</span></h2>
            <p class="mt-4 text-slate-400">Solusi teknologi end-to-end untuk kebutuhan bisnis Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (empty($services)): ?>
                <div class="col-span-1 md:col-span-3 text-center text-slate-500 py-10">
                    Layanan sedang diperbarui.
                </div>
            <?php else: ?>
                <?php foreach ($services as $svc): ?>
                    <div class="bg-slate-950 p-8 rounded-2xl border border-slate-800 hover:border-brand transition-colors group">
                        <div class="w-14 h-14 bg-slate-800 rounded-lg flex items-center justify-center text-brand mb-6 group-hover:bg-brand group-hover:text-slate-900 transition-colors">
                            <?= $svc['icon'] ?>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3"><?= esc($svc['title']) ?></h3>
                        <p class="text-slate-400 leading-relaxed"><?= esc($svc['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="portofolio" class="py-20 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold text-white sm:text-4xl">Karya <span class="text-brand">Terbaru</span></h2>
                <p class="mt-4 text-slate-400">Studi kasus proyek yang telah berhasil kami selesaikan.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php if (empty($portfolios)): ?>
                <div class="col-span-1 md:col-span-2 text-center py-10 text-slate-500">
                    Karya portofolio sedang disiapkan.
                </div>
            <?php else: ?>
                <?php foreach ($portfolios as $item): ?>
                    <div class="group rounded-2xl overflow-hidden bg-slate-900 border border-slate-800">
                        <div class="h-64 bg-slate-800 overflow-hidden relative">
                            <?php if ($item['cover_image'] != 'default-cover.jpg'): ?>
                                <img src="<?= base_url('uploads/portfolios/' . $item['cover_image']) ?>" alt="<?= esc($item['title']) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <?php else: ?>
                                <div class="absolute inset-0 flex items-center justify-center text-slate-600">No Image</div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-slate-900/50 group-hover:bg-transparent transition-colors duration-300"></div>
                        </div>
                        <div class="p-8">
                            <div class="flex gap-2 mb-4 flex-wrap">
                                <?php if (!empty($item['tech_stack'])): ?>
                                    <?php foreach ($item['tech_stack'] as $tech): ?>
                                        <span class="px-3 py-1 text-xs font-medium bg-slate-800 text-brand rounded-full"><?= esc($tech) ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2 group-hover:text-brand transition-colors"><?= esc($item['title']) ?></h3>
                            <p class="text-slate-400 line-clamp-2"><?= esc($item['description']) ?></p>
                            <?php if (!empty($item['project_url'])): ?>
                                <a href="<?= esc($item['project_url']) ?>" target="_blank" class="inline-block mt-4 text-sm font-bold text-brand hover:underline">Kunjungi Proyek &rarr;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="kontak" class="py-20 bg-slate-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-950 p-8 md:p-12 rounded-3xl border border-slate-800 text-center relative overflow-hidden">
            <h2 class="text-3xl font-bold text-white mb-4">Siap Memulai Proyek Anda?</h2>
            <p class="text-slate-400 mb-8 max-w-2xl mx-auto">Tinggalkan pesan di bawah ini dan tim teknis kami akan segera menghubungi Anda untuk mendiskusikan kebutuhan arsitektur digital Anda.</p>

            <?php if (session()->getFlashdata('success_message')): ?>
                <div class="mb-8 bg-brand/10 border border-brand text-brand px-4 py-3 rounded-lg text-sm font-medium text-left">
                    <?= session()->getFlashdata('success_message') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('contact/store') ?>" method="POST" class="space-y-6 text-left max-w-2xl mx-auto relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Email</label>
                        <input type="email" name="email" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Subjek Proyek</label>
                    <input type="text" name="subject" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Detail Kebutuhan</label>
                    <textarea name="content" rows="4" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors"></textarea>
                </div>
                <button type="submit" class="w-full bg-brand hover:bg-lime-400 text-slate-900 font-bold py-4 rounded-lg transition-colors">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>