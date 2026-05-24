<?php

/**
 * @var array $messages
 */
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Kotak Masuk</h2>
        <p class="text-slate-400 text-sm mt-1">Kelola pesan dan prospek dari pengunjung website.</p>
    </div>
</div>

<div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900/50 text-slate-400 text-sm">
                    <th class="px-6 py-4 font-medium w-16">Status</th>
                    <th class="px-6 py-4 font-medium">Pengirim</th>
                    <th class="px-6 py-4 font-medium">Subjek</th>
                    <th class="px-6 py-4 font-medium">Tanggal</th>
                    <th class="px-6 py-4 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            Belum ada pesan masuk.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($messages as $row): ?>
                        <tr class="hover:bg-slate-800/50 transition-colors <?= $row['is_read'] == 0 ? 'bg-slate-900/40' : '' ?>">
                            <td class="px-6 py-4">
                                <?php if ($row['is_read'] == 0): ?>
                                    <span class="w-3 h-3 bg-brand rounded-full inline-block animate-pulse"></span>
                                <?php else: ?>
                                    <span class="w-3 h-3 bg-slate-700 rounded-full inline-block"></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <h4 class="text-white font-medium <?= $row['is_read'] == 0 ? 'font-bold' : '' ?>"><?= esc($row['name']) ?></h4>
                                <span class="text-xs text-slate-400"><?= esc($row['email']) ?></span>
                            </td>
                            <td class="px-6 py-4 text-slate-300 <?= $row['is_read'] == 0 ? 'font-bold text-white' : '' ?>">
                                <?= esc($row['subject']) ?>
                            </td>
                            <td class="px-6 py-4 text-slate-400 text-sm">
                                <?= date('d M Y, H:i', strtotime($row['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="<?= base_url('admin/message/read/' . $row['id']) ?>" class="text-brand hover:text-lime-400 text-sm font-medium">Baca</a>
                                <a href="<?= base_url('admin/message/delete/' . $row['id']) ?>" onclick="return confirm('Hapus pesan ini?');" class="text-red-400 hover:text-red-300 text-sm font-medium">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>