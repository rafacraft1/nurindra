<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-white">Manajemen Portofolio</h2>
        <p class="text-slate-400 text-sm mt-1">Kelola daftar karya dan studi kasus proyek Anda.</p>
    </div>
    <a href="<?= base_url('admin/portfolio/create') ?>" class="bg-brand hover:bg-lime-400 text-slate-900 font-bold px-4 py-2 rounded-lg transition-colors flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Proyek
    </a>
</div>

<div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900/50 text-slate-400 text-sm">
                    <th class="px-6 py-4 font-medium w-16">No</th>
                    <th class="px-6 py-4 font-medium">Informasi Proyek</th>
                    <th class="px-6 py-4 font-medium">Platform</th>
                    <th class="px-6 py-4 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <?php if (empty($portfolios)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                            Belum ada data portofolio. Silakan tambah proyek baru.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1;
                    foreach ($portfolios as $row): ?>
                        <tr class="hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4 text-slate-400"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-12 w-20 bg-slate-800 rounded flex-shrink-0 mr-4 overflow-hidden border border-slate-700">
                                        <?php if ($row['cover_image'] != 'default-cover.jpg'): ?>
                                            <img src="<?= base_url('uploads/portfolios/' . $row['cover_image']) ?>" alt="<?= $row['title'] ?>" class="w-full h-full object-cover">
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium"><?= esc($row['title']) ?></h4>
                                        <span class="text-xs text-slate-400">
                                            <?= !empty($row['tech_stack']) ? esc(implode(', ', $row['tech_stack'])) : '-' ?>
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium bg-slate-800 text-brand rounded-full">
                                    <?= esc($row['platform']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="<?= base_url('admin/portfolio/edit/' . $row['id']) ?>" class="text-blue-400 hover:text-blue-300 text-sm font-medium">Edit</a>
                                <a href="<?= base_url('admin/portfolio/delete/' . $row['id']) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus proyek ini?');" class="text-red-400 hover:text-red-300 text-sm font-medium">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>