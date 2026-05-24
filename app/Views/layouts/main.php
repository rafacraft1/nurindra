<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Company Profile | Web & Android Dev' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body class="bg-slate-950 text-slate-200 font-sans antialiased overflow-x-hidden">

    <?= $this->include('components/navbar') ?>

    <main class="min-h-screen">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('components/footer') ?>

</body>

</html>