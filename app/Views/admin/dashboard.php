<?php

/**
 * @var int $totalPortfolio
 * @var int $totalUnread
 * @var int $totalService
 * @var array $recentMessages
 */
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-slate-950 border border-slate-800 p-6 rounded-2xl">
        <div class="flex items-center justify-between">
            <h3 class="text-slate-400 font-medium">Total Portofolio</h3>
            <span class="text-brand bg-brand/10 p-2 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </span>
        </div>
        <p class="text-3xl font-bold text-white mt-4"><?= $totalPortfolio ?></p>
    </div>

    <div class="bg-slate-950 border border-slate-800 p-6 rounded-2xl">
        <div class="flex items-center justify-between">
            <h3 class="text-slate-400 font-medium">Pesan Masuk (Unread)</h3>
            <span class="text-brand bg-brand/10 p-2 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </span>
        </div>
        <p class="text-3xl font-bold text-white mt-4"><?= $totalUnread ?></p>
    </div>

    <div class="bg-slate-950 border border-slate-800 p-6 rounded-2xl">
        <div class="flex items-center justify-between">
            <h3 class="text-slate-400 font-medium">Total Layanan</h3>
            <span class="text-brand bg-brand/10 p-2 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </span>
        </div>
        <p class="text-3xl font-bold text-white mt-4"><?= $totalService ?></p>
    </div>
</div>

<div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-800 flex justify-between items-center">
        <h3 class="text-lg font-bold text-white">Pesan Terbaru</h3>
        <a href="<?= base_url('admin/message') ?>" class="text-sm text-brand hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900/50 text-slate-400 text-sm">
                    <th class="px-6 py-4 font-medium">Nama</th>
                    <th class="px-6 py-4 font-medium">Subjek</th>
                    <th class="px-6 py-4 font-medium">Tanggal</th>
                    <th class="px-6 py-4 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <?php if (empty($recentMessages)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                            Belum ada pesan terbaru.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentMessages as $msg): ?>
                        <tr class="hover:bg-slate-800/50 transition-colors <?= $msg['is_read'] == 0 ? 'bg-slate-900/40' : '' ?>">
                            <td class="px-6 py-4 text-white">
                                <div class="flex items-center gap-2">
                                    <?php if ($msg['is_read'] == 0): ?>
                                        <span class="w-2 h-2 bg-brand rounded-full inline-block"></span>
                                    <?php endif; ?>
                                    <span class="<?= $msg['is_read'] == 0 ? 'font-bold' : '' ?>"><?= esc($msg['name']) ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-300 <?= $msg['is_read'] == 0 ? 'font-bold text-white' : '' ?>">
                                <?= esc($msg['subject']) ?>
                            </td>
                            <td class="px-6 py-4 text-slate-400 text-sm">
                                <?= date('d M Y', strtotime($msg['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="<?= base_url('admin/message/read/' . $msg['id']) ?>" class="text-brand hover:text-lime-400 text-sm font-medium">Lihat Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>