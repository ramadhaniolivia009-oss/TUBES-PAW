@extends('admin.layout')

@section('title', 'User & Akun — Mood Station')
@section('header_title', 'User & Akun')
@section('header_subtitle', 'Kelola akun admin, kasir, dan pelanggan terdaftar.')
@section('search_action', route('admin.users.index'))

@push('styles')
<style>
    .filter-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .pill-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
    .pill-tab {
        padding: 7px 15px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        background: #ffffff;
        color: #2b3531;
        border: 1px solid #d5dbd8;
    }
    .pill-tab.active {
        background: #0c4a39;
        color: #ffffff;
        border-color: #0c4a39;
    }
    .btn-primary-green {
        background: #0c4a39;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .btn-secondary-white {
        background: #ffffff;
        color: #2b3531;
        border: 1px solid #d5dbd8;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .user-grid {
        display: grid;
        grid-template-columns: 1.55fr 1fr;
        gap: 18px;
        align-items: start;
    }
    .user-table-card {
        padding: 0;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #dce1de;
        border-radius: 14px;
    }
    table { width: 100%; border-collapse: collapse; font-size: 12px; }
    thead tr { background: #ffffff; }
    th {
        text-align: left;
        font-size: 11.5px;
        font-weight: 600;
        color: #5c6762;
        padding: 14px 16px;
        border-bottom: 1px solid #e6eae8;
    }
    td {
        padding: 16px 16px;
        border-bottom: 1px solid #eef1ef;
        vertical-align: middle;
    }
    tbody tr:last-child td { border-bottom: none; }
    tr.row-first { background: #f3f5f4; }
    tr.row-selected { background: #eef3f0; }
    .acc-name {
        font-weight: 700;
        color: #18221e;
        line-height: 1.3;
        max-width: 90px;
    }
    .acc-code {
        font-size: 10.5px;
        color: #7c8782;
        margin-top: 3px;
    }
    .contact-email {
        color: #2b3531;
        line-height: 1.3;
        max-width: 175px;
        overflow-wrap: anywhere;
    }
    .contact-phone {
        font-size: 10.5px;
        color: #7c8782;
        margin-top: 3px;
    }
    .badge-verified {
        background: #dcfce7;
        color: #15803d;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-otp {
        background: #fef3c7;
        color: #b45309;
        padding: 5px 12px;
        border-radius: 14px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
        text-align: center;
        line-height: 1.25;
    }
    .edit-btn {
        color: #0c4a39;
        font-weight: 700;
        text-decoration: none;
        font-size: 12px;
    }
    .field { margin-bottom: 13px; }
    .field label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #2b3531;
        margin-bottom: 6px;
    }
    .field input, .field select {
        width: 100%;
        padding: 9px 11px;
        border: 1px solid #d5dcd8;
        border-radius: 8px;
        background: #ffffff;
        font-size: 12px;
        color: #18221e;
    }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .security-box {
        background: #f1f4f2;
        border: 1px solid #dfe5e2;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 11px;
        color: #5c6762;
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin: 6px 0 16px;
        line-height: 1.4;
    }
    .btn-trash {
        background: #ffffff;
        border: 1px solid #fecaca;
        color: #dc2626;
        border-radius: 8px;
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    @media (max-width: 960px) {
        .user-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
  @php
        $displayUsers = collect([
            (object) ['id' => 1, 'name' => 'Neonal Okta', 'email' => 'okta.admin@moodstation_cafe.com', 'phone' => '0812-9000-1122', 'role' => 'admin', 'is_active' => 1],
            (object) ['id' => 2, 'name' => 'Bestari Siregar', 'email' => 'bestari.admin@moodstation_cafe.com', 'phone' => '0813-4567-8910', 'role' => 'kasir', 'is_active' => 1],
            (object) ['id' => 3, 'name' => 'Qolinta Mora', 'email' => 'qolinta.mora@gmail.com', 'phone' => '0812-3456-7890', 'role' => 'customer', 'is_active' => 1],
            (object) ['id' => 4, 'name' => 'Agni Olivia', 'email' => 'agni.olivia@gmail.com', 'phone' => '0857-1122-3344', 'role' => 'customer', 'is_active' => 0],
        ]);
    @endphp

    <div class="filter-row">
        <div class="pill-tabs">
            <a href="{{ route('admin.users.index') }}" class="pill-tab {{ ($role ?? '') === '' ? 'active' : '' }}">Semua ({{ $counts['all'] ?? $displayUsers->count() }})</a>
            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="pill-tab {{ ($role ?? '') === 'admin' ? 'active' : '' }}">Admin</a>
            <a href="{{ route('admin.users.index', ['role' => 'kasir']) }}" class="pill-tab {{ ($role ?? '') === 'kasir' ? 'active' : '' }}">Kasir</a>
            <a href="{{ route('admin.users.index', ['role' => 'customer']) }}" class="pill-tab {{ ($role ?? '') === 'customer' ? 'active' : '' }}">Pelanggan</a>
        </div>
        <a href="{{ route('admin.users.index', ['new' => 1]) }}" class="btn-primary-green">
            <i class="fa-solid fa-user-plus"></i> Tambah User
        </a>
    </div>

    <div class="user-grid">
        <div class="user-table-card">
            <table>
                <thead>
                    <tr>
                        <th>Akun</th>
                        <th>Kontak</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($displayUsers as $index => $item)
                        @php
                            $isSelected = (($selectedUser ?? null) && $selectedUser->id === $item->id);
                            $rowClass = $isSelected ? 'row-selected' : ($index === 0 ? 'row-first' : '');
                        @endphp
                        <tr class="{{ $rowClass }}">
                            <td>
                                <div class="acc-name">{{ $item->name }}</div>
                                <div class="acc-code">USR-{{ str_pad((string) $item->id, 3, '0', STR_PAD_LEFT) }}</div>
                            </td>
                            <td>
                                <div class="contact-email">{{ $item->email }}</div>
                                <div class="contact-phone">{{ $item->phone ?? '-' }}</div>
                            </td>
                            <td style="font-weight:700;color:#2b3531;">
                                @if ($item->role === 'admin') Admin
                                @elseif ($item->role === 'kasir') Kasir
                                @else Pelanggan
                                @endif
                            </td>
                            <td>
                                @if ($item->is_active)
                                    <span class="badge-verified">Terverifikasi</span>
                                @else
                                    <span class="badge-otp">Menunggu<br>OTP</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.users.index', array_merge(request()->except('new'), ['edit' => $item->id])) }}" class="edit-btn">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            @if (request()->boolean('new'))
                <h2 style="margin:0 0 16px;font-size:16px;font-weight:700;">Tambah User Baru</h2>

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    <div class="field">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Neonal Okta" required>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="text" name="email" value="{{ old('email') }}" placeholder="nama@moodstation_cafe.com" required>
                    </div>
                    <div class="field">
                        <label>Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812-9000-1122">
                    </div>
                    <div class="grid-2">
                        <div class="field">
                            <label>Peran Akun</label>
                            <select name="role">
                                <option value="admin">Admin</option>
                                <option value="kasir">Kasir</option>
                                <option value="customer" selected>Pelanggan</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Status Verifikasi</label>
                            <select name="is_active">
                                <option value="1" selected>Terverifikasi</option>
                                <option value="0">Menunggu OTP</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label>Kata Sandi</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="security-box">
                        <i class="fa-solid fa-shield-halved" style="color:#0c4a39;margin-top:2px;"></i>
                        <span>Kata sandi dan token autentikasi tidak pernah ditampilkan.</span>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:8px;">
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary-white">Batal</a>
                        <button type="submit" class="btn-primary-green">
                            <i class="fa-regular fa-floppy-disk"></i> Simpan Akun
                        </button>
                    </div>
                </form>
            @else
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                    <h2 style="margin:0;font-size:16px;font-weight:700;">
                        Edit Akun:{{ ($selectedUser ?? null) ? ' ' . $selectedUser->name : '' }}
                    </h2>
                    @if ($selectedUser ?? null)
                        <form method="POST" action="{{ route('admin.users.destroy', $selectedUser) }}" onsubmit="return confirm('Hapus akun ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-trash" title="Hapus Akun">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    @else
                        <span class="btn-trash" style="opacity:0.45;pointer-events:none;">
                            <i class="fa-regular fa-trash-can"></i>
                        </span>
                    @endif
                </div>

                <form method="POST" action="{{ ($selectedUser ?? null) ? route('admin.users.update', $selectedUser) : '#' }}">
                    @csrf
                    @if ($selectedUser ?? null)
                        @method('PUT')
                    @endif

                    <div class="field">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $selectedUser->name ?? '') }}">
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="text" name="email" value="{{ old('email', $selectedUser->email ?? '') }}">
                    </div>
                    <div class="field">
                        <label>Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $selectedUser->phone ?? '') }}">
                    </div>
                    <div class="grid-2">
                        <div class="field">
                            <label>Peran Akun</label>
                            <select name="role">
                                <option value="admin" {{ ($selectedUser->role ?? 'admin') === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="kasir" {{ ($selectedUser->role ?? '') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                                <option value="customer" {{ ($selectedUser->role ?? '') === 'customer' ? 'selected' : '' }}>Pelanggan</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Status Verifikasi</label>
                            <select name="is_active">
                                <option value="1" {{ ($selectedUser->is_active ?? 1) ? 'selected' : '' }}>Terverifikasi</option>
                                <option value="0" {{ isset($selectedUser) && !$selectedUser->is_active ? 'selected' : '' }}>Menunggu OTP</option>
                            </select>
                        </div>
                    </div>

                    <div class="security-box">
                        <i class="fa-solid fa-shield-halved" style="color:#0c4a39;margin-top:2px;"></i>
                        <span>Kata sandi dan token autentikasi tidak pernah ditampilkan.</span>
                    </div>

                    <div style="display:flex;justify-content:flex-end;gap:8px;">
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary-white">Batal</a>
                        <button type="submit" class="btn-primary-green">
                            <i class="fa-regular fa-floppy-disk"></i> Simpan Akun
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection