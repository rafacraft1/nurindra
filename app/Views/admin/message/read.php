<?php

/**
 * @var array $message
 */
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Detail Pesan</h2>
        <p class="text-slate-400 text-sm mt-1">Membaca pesan dari prospek klien.</p>
    </div>
    <a href="<?= base_url('admin/message') ?>" class="bg-slate-800 hover:bg-slate-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali ke Kotak Masuk
    </a>
</div>

<div class="bg-slate-950 border border-slate-800 rounded-2xl p-8 max-w-4xl">
    <div class="border-b border-slate-800 pb-6 mb-6">
        <h3 class="text-2xl font-bold text-white mb-2"><?= esc($message['subject']) ?></h3>
        <div class="flex justify-between items-center mt-4">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-brand font-bold mr-4">
                    <?= strtoupper(substr($message['name'], 0, 1)) ?>
                </div>
                <div>
                    <p class="text-white font-medium"><?= esc($message['name']) ?></p>
                    <a href="mailto:<?= esc($message['email']) ?>" class="text-sm text-brand hover:underline"><?= esc($message['email']) ?></a>
                </div>
            </div>
            <div class="text-sm text-slate-400">
                <?= date('d F Y, H:i', strtotime($message['created_at'])) ?>
            </div>
        </div>
    </div>

    <div class="text-slate-300 leading-relaxed whitespace-pre-wrap min-h-[150px]">
        <?= esc($message['content']) ?>
    </div>

    <div class="pt-6 mt-8 border-t border-slate-800 flex justify-end gap-3">
        <a href="mailto:<?= esc($message['email']) ?>" class="bg-brand hover:bg-lime-400 text-slate-900 font-bold px-6 py-2.5 rounded-lg transition-colors">
            Balas via Email
        </a>
        <a href="<?= base_url('admin/message/delete/' . $message['id']) ?>" onclick="return confirm('Hapus pesan ini?');" class="bg-red-500/10 hover:bg-red-500/20 text-red-500 font-bold px-6 py-2.5 rounded-lg transition-colors">
            Hapus Pesan
        </a>
    </div>
</div>

<?= $this->endSection() ?>