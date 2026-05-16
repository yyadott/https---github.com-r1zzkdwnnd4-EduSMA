<?php

namespace App\Controllers;

class Student extends BaseController
{
    public function dashboard()
    {
        $data['active_menu'] = 'dashboard';
        return view('siswa/dashboard/index', $data);
    }

    public function kelas()
    {
        $data['active_menu'] = 'kelas';
        return view('siswa/kelas/index', $data);
    }

     public function profile()
    {
        $data['active_menu'] = 'profile';
        return view('siswa/profile/index', $data);
    }

    public function assignment()
    {
        $data['active_menu'] = 'assignment';
        return view('siswa/assignment/index', $data);
    }
}