<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\GuruModel;
use App\Models\StaffModel;
use App\Models\OrangTuaModel;


class Dashboard extends BaseController
{
    public function index()
    {
        $siswaModel   = new SiswaModel();
        $guruModel    = new GuruModel();
        $staffModel   = new StaffModel();
        $ortuModel    = new OrangTuaModel();
       

        $data = [
            'title'        => 'Dashboard',
            'jumlahSiswa'  => $siswaModel->countAllResults(),
            'jumlahGuru'   => $guruModel->countAllResults(),
            'jumlahStaff'  => $staffModel->countAllResults(),
            'jumlahOrtu'   => $ortuModel->countAllResults(),
           
        ];

        return view('dashboard/index', $data);
    }
}
