<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $role = session('role');
$isAdmin = ($role === 'admin');
?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6 mt-6">

        <h2 class="text-2xl font-bold mb-4 text-center">Pending Users</h2>

        <!-- Flash messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div style="background-color:#d4edda; color:#155724; padding:10px 15px; border-radius:6px; border:1px solid #c3e6cb; margin-bottom:15px; text-align:center;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div style="background-color:#f8d7da; color:#721c24; padding:10px 15px; border-radius:6px; border:1px solid #f5c6cb; margin-bottom:15px; text-align:center;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Tabel Pending Users -->
        <table border="1" cellpadding="10" cellspacing="0" width="80%" 
               style="border-collapse: collapse; margin:0 auto; text-align:center;">
            <tr style="background:#e9e9e9; font-weight:bold;">
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <?php if ($isAdmin): ?>
                    <th style="width:180px;">Aksi</th>
                <?php endif; ?>
            </tr>

            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= esc($user['name']) ?></td>
                    <td><?= esc($user['email']) ?></td>
                    <td><?= ucfirst($user['role'] ?? '-') ?></td>

                    <?php if ($isAdmin): ?>
                        <td>
                            <form method="post" action="<?= site_url('approve-user/' . $user['id']) ?>" style="display:inline-block;">
                                <?= csrf_field() ?>
                                <button type="submit" 
                                        style="background:#0A7C30; color:white; padding:5px 10px; border:none; border-radius:5px; cursor:pointer;">
                                    Approve
                                </button>
                            </form>

                            <form method="post" action="<?= site_url('reject-user/' . $user['id']) ?>" 
                                  style="display:inline-block; margin-left:5px;">
                                <?= csrf_field() ?>
                                <button type="submit" 
                                        style="background:#B80000; color:white; padding:5px 10px; border:none; border-radius:5px; cursor:pointer;">
                                    Reject
                                </button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= $isAdmin ? 4 : 3 ?>" style="text-align:center; padding:12px;">
                        Belum ada user pending.
                    </td>
                </tr>
            <?php endif; ?>
        </table>

    </div>
</div>

<?= $this->endSection() ?>
