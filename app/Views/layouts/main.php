<!-- Layout Wrapper -->
<div class="layout-wrapper">

    <?= $this->include('layouts/header') ?>
    <?= $this->include('layouts/sidebar') ?>

    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl content-wrapper">
        
        <!-- Navbar -->
        <?= $this->include('layouts/navbar') ?>

        <!-- Konten halaman -->
        <?= $this->renderSection('content') ?>

    </main>

    <?= $this->include('layouts/footer') ?>

</div>

<?= $this->include('layouts/scripts') ?>
