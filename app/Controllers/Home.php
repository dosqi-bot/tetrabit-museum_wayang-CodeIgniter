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

    public function admin_categories()
    {
        return view('admin/categories/index', ['showSidebar' => true]);
    }

    public function admin_categories_create()
    {
        return view('admin/categories/create', ['showSidebar' => true]);
    }

    public function admin_categories_edit($id)
    {
        return view('admin/categories/edit', ['showSidebar' => true, 'id' => $id]);
    }

    public function admin_collections()
    {
        return view('admin/collections/index', ['showSidebar' => true]);
    }

    public function admin_collections_create()
    {
        return view('admin/collections/create', ['showSidebar' => true]);
    }

    public function admin_collections_edit($id)
    {
        return view('admin/collections/edit', ['showSidebar' => true, 'id' => $id]);
    }

    public function admin_ticket_prices()
    {
        return view('admin/ticket-prices/index', ['showSidebar' => true]);
    }

    public function admin_ticket_prices_create()
    {
        return view('admin/ticket-prices/create', ['showSidebar' => true]);
    }

    public function admin_ticket_prices_edit($id)
    {
        return view('admin/ticket-prices/edit', ['showSidebar' => true, 'id' => $id]);
    }

    public function admin_visitor_categories()
    {
        return view('admin/visitor_categories/index', ['showSidebar' => true]);
    }

    public function admin_visitor_categories_create()
    {
        return view('admin/visitor_categories/create', ['showSidebar' => true]);
    }

    public function admin_visitor_categories_edit($id)
    {
        return view('admin/visitor_categories/edit', [
            'showSidebar' => true,
            'id' => $id
        ]);
    }

    public function admin_operational_hours()
    {
        return view('admin/operational_hours/index', ['showSidebar' => true]);
    }

    public function admin_operational_hours_edit($id)
    {
        return view('admin/operational_hours/edit', [
            'showSidebar' => true,
            'id' => $id
        ]);
    }
}
