<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Dashboard | DevStudio' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body class="bg-slate-900 text-slate-200 font-sans antialiased overflow-hidden flex h-screen">

    <?= $this->include('components/admin_sidebar') ?>

    <div class="flex-1 flex flex-col overflow-hidden relative">
        <?= $this->include('components/admin_header') ?>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-900 p-6">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

</body>

</html>