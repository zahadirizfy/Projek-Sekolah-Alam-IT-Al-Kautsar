<!-- Plugin for charts -->
<script src="<?= base_url('assets/js/plugins/chartjs.min.js') ?>"></script>

<!-- Plugin for scrollbar -->
<script src="<?= base_url('assets/js/plugins/perfect-scrollbar.min.js') ?>"></script>

<!-- Main JS -->
<script src="<?= base_url('assets/js/argon-dashboard-tailwind.js?v=1.0.1') ?>"></script>

<!-- Optional: SweetAlert jika ingin -->
<?php if (session()->getFlashdata('success')): ?>
<script>
    Swal.fire("Success", "<?= session()->getFlashdata('success') ?>", "success");
</script>
<?php endif; ?>
