<?php

use App\Models\ActivityLogModel;

/**
 * SIMPAN ACTIVITY LOG (AMAN, TIDAK MEMBUNUH FITUR UTAMA)
 */
if (!function_exists('logActivity')) {
    function logActivity(string $action, string $description): void
{
    try {
        $session = session();

        if (!$session->has('user_id')) {
            return;
        }

        $model = new \App\Models\ActivityLogModel();
        $model->insert([
            'user_id'     => $session->get('user_id'),
            'user_name'   => $session->get('nama'),
            'user_role'   => $session->get('role'),
            'action_type' => $action,
            'description' => $description,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

    } catch (\Throwable $e) {
        log_message('error', $e->getMessage());
    }
}

}

/**
 * BADGE ACTIVITY (UNTUK VIEW)
 */
if (!function_exists('activityBadge')) {
    function activityBadge(?string $action): string
    {
        return match ($action) {
            'create' => '<span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">CREATE</span>',
            'update' => '<span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">UPDATE</span>',
            'delete' => '<span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">DELETE</span>',
            'print'  => '<span class="px-2 py-1 text-xs rounded bg-purple-100 text-purple-700">PRINT</span>',
            default  => '<span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700">OTHER</span>',
        };
    }
}
