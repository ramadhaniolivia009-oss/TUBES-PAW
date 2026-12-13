<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User — Moods Station</title>
    <style>
        body { font-family: sans-serif; background: #f3f5f4; padding: 30px; margin: 0; }
        .card { max-width: 480px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 16px; border: 1px solid #e3e7e4; }
        .field { margin-bottom: 12px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; }
        input, select { width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #d5dcd8; }
        .err { color: #b42318; font-size: 12px; margin-top: 4px; }
        .btn { background: #0c4a39; color: #fff; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .back { margin-right: 12px; color: #555; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Edit User</h2>
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="field">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label>Email</label>
            <input type="text" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label>Nomor WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
            @error('phone')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label>Peran</label>
            <select name="role">
                <option value="customer" @selected(old('role', $user->role) === 'customer')>Pelanggan</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
            @error('role')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label>Password Baru (opsional)</label>
            <input type="password" name="password">
            @error('password')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', (bool) $user->is_active))> Terverifikasi / Aktif</label>
        </div>
        <a href="{{ route('admin.users.index') }}" class="back">← Kembali</a>
        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
</div>
</body>
</html>