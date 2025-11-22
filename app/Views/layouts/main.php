<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin Dashboard') ?> - Modernize</title>
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logos/favicon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.min.css') ?>">
</head>

<body>
    <!-- TEST: Main layout loaded -->

    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

        <!-- Top Promotional Strip -->
        <?= view('layouts/components/topstrip') ?>

        <!-- Sidebar Start -->

        <?= view('layouts/components/sidebar') ?>

        <!-- Sidebar End -->

        <!-- Main wrapper -->
        <div class="body-wrapper">
            <!-- Header Start -->
            <?= view('layouts/components/header') ?>
            <!-- Header End -->

            <!-- <div class="body-wrapper-inner"> -->
            <div class="container-fluid">
                <!-- Page Content -->

                <!-- Load dynamic page views here -->
                <?php if (!empty($_view_files)): ?>
                    <?php foreach ($_view_files as $file): ?>
                        <?= view($file) ?>
                    <?php endforeach; ?>
                <?php endif; ?>


            </div>
        </div>
    </div>

    <!-- Footer Scripts -->
    <?= view('layouts/components/footer_scripts') ?>
</body>

</html>