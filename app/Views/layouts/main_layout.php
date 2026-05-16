<!-- app/Views/layouts/main_layout.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EduSMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/custom_style.css'); ?>">

</head>
<body class="bg-light">
            <!-- Navbar -->
            <?= $this->include('layouts/partials/navbar') ?>

            <!-- Sidebar -->
            <?= $this->include('layouts/partials/sidebar') ?>

            <!-- Konten Utama -->
            <main class="flex-grow-1 p-4">
                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <?= $this->include('layouts/partials/footer') ?>
</body>
</html>