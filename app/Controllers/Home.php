<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('user/index', ['showSidebar' => false]);
    }

    // TAMBAHKAN FUNGSI INI
    public function login()
    {
        // Pastikan kamu sudah membuat file views/auth/login.php
        return view('auth/login', ['showSidebar' => false]);
    }

    public function admin()
    {
        // Pastikan mengirim showSidebar true
        return view('admin/index', [
            'showSidebar' => true
        ]);
    }

    public function profile()
    {
        return view('user/profile', ['showSidebar' => false]);
    }

    public function koleksi()
    {
        return view('user/koleksi', ['showSidebar' => false]);
    }

    public function kunjungan()
    {
        return view('user/kunjungan', ['showSidebar' => false]);
    }
}
