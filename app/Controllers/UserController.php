<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    public function pending()
    {
        $userModel = new UserModel();

        $data['users'] = $userModel->where('is_approved', 0)->findAll();

        return view('infouser/pending_users', $data);
    }

    public function approve($id)
    {
        $userModel = new UserModel();

        $userModel->update($id, ['is_approved' => 1]);

        return redirect()->back()->with('success', 'User berhasil disetujui');
    }

    public function reject($id)
    {
        $userModel = new UserModel();

        $userModel->delete($id);

        return redirect()->back()->with('success', 'User ditolak dan dihapus');
    }

    // -------------------------
    // Method untuk daftar semua user
    // -------------------------
    public function index()
    {
        $userModel = new UserModel();

        $data['users'] = $userModel->findAll();

        return view('infouser/all_users', $data);
    }

    public function delete($id)
    {
        $userModel = new UserModel();

        if (!$userModel->find($id)) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        $userModel->delete($id);

        return redirect()->back()->with('success', 'User berhasil dihapus');
    }
}
