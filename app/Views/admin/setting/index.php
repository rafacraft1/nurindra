<?php

/**
 * @var array $settings
 */
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Pengaturan Situs</h2>
        <p class="text-slate-400 text-sm mt-1">Ubah informasi global website Anda.</p>
    </div>
</div>

<div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 md:p-8 max-w-4xl">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-6 bg-brand/10 border border-brand text-brand px-4 py-3 rounded-lg text-sm font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/setting/update') ?>" method="POST" class="space-y-6">

        <?php foreach ($settings as $setting): ?>
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2 capitalize">
                    <?= esc(str_replace('_', ' ', $setting['key'])) ?>
                </label>

                <?php if (strlen($setting['value']) > 100): ?>
                    <!-- Gunakan textarea jika value panjang -->
                    <textarea name="<?= esc($setting['key']) ?>" rows="4" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors"><?= esc($setting['value']) ?></textarea>
                <?php else: ?>
                    <!-- Gunakan input text biasa -->
                    <input type="text" name="<?= esc($setting['key']) ?>" value="<?= esc($setting['value']) ?>" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors">
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <!-- Kolom tambahan dinamis jika ingin menambah pengaturan baru -->
        <div class="pt-6 mt-6 border-t border-slate-800">
            <h3 class="text-lg font-bold text-white mb-4">Tambah Pengaturan Baru</h3>
            <div class="flex gap-4">
                <input type="text" name="new_key_placeholder" disabled placeholder="Key (Otomatis dibuat via Database)" class="w-1/3 bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-slate-500 cursor-not-allowed">
                <p class="text-sm text-slate-400 py-2">Untuk menambah *key* pengaturan baru, silakan insert langsung via *Database* tabel `site_settings`. Menu ini akan otomatis merendernya.</p>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="bg-brand hover:bg-lime-400 text-slate-900 font-bold px-6 py-3 rounded-lg transition-colors">
                Simpan Pengaturan
            </button>
        </div>

    </form>
</div>

<?= $this->endSection() ?>