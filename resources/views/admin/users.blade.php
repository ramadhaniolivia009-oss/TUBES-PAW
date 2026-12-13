@extends('admin.layout')

@section('title', 'User & Account - Mood Station Cafe')
@section('page-title', 'User & Account')

@section('content')

<div class="ms-users-page">

    <div class="ms-users-heading">
        <div>
            <h1>User & Account</h1>
            <p>Kelola akun Admin, Kasir, dan Pelanggan Mood Station Cafe.</p>
        </div>

        <button type="button" class="ms-user-add-btn" onclick="openUserModal()">
            + Tambah Akun
        </button>
    </div>

    @if(session('success'))
        <div class="ms-user-alert success">{{ session('success') }}</div>
    @endif

    <div class="ms-user-summary">
        <div class="ms-user-summary-card">
            <span>Total Akun</span>
            <strong>{{ $users->count() }}</strong>
        </div>
        <div class="ms-user-summary-card">
            <span>Admin</span>
            <strong>{{ $users->where('role', 'admin')->count() }}</strong>
        </div>
        <div class="ms-user-summary-card">
            <span>Kasir</span>
            <strong>{{ $users->where('role', 'kasir')->count() }}</strong>
        </div>
        <div class="ms-user-summary-card">
            <span>Pelanggan</span>
            <strong>{{ $users->where('role', 'customer')->count() }}</strong>
        </div>
    </div>

    <section class="ms-user-panel">

        <div class="ms-user-panel-header">
            <div>
                <h2>Daftar Akun</h2>
                <p>Informasi seluruh pengguna yang terdaftar.</p>
            </div>

            <input type="search"
                   id="userSearch"
                   placeholder="Cari nama atau email..."
                   oninput="filterUsers()">
        </div>

        <div class="ms-user-tabs">
            <button class="active" onclick="filterRole('all', this)">Semua</button>
            <button onclick="filterRole('admin', this)">Admin</button>
            <button onclick="filterRole('kasir', this)">Kasir</button>
            <button onclick="filterRole('customer', this)">Pelanggan</button>
        </div>

        <div class="ms-user-table-wrapper">
            <table class="ms-user-table">
                <thead>
                    <tr>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Tanggal Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="userTableBody">
                    @forelse($users as $user)
                        <tr data-role="{{ $user->role }}"
                            data-search="{{ strtolower($user->name.' '.$user->email) }}">

                            <td>
                                <strong>{{ $user->name