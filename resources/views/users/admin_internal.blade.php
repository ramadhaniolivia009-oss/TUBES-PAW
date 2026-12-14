<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User — Moods Station</title>
    <link rel="stylesheet" href="{{ asset('css/moods-admin.css') }}">
</head>

<body class="ms-admin">

<div class="ms-admin-layout">

    <aside class="ms-admin-sidebar">
        <div class="ms-admin-brand">MOODS <span>STATION</span></div>

        <nav class="ms-admin-menu">
            <a href="{{ route('admin.internal') }}" class="active">Manajemen User</a>
            <a href="{{ route('admin.internal') }}">Data Pelanggan</a>
        </nav>
    </aside>

    <main class="ms-admin-main">

        <header class="ms-admin-header">
            <div>
                <h1>Manajemen User & Pelanggan</h1>
                <p class="ms-admin-muted">
                    Selamat datang, {{ $user->name }}
                </p>
            </div>

            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button type="submit" class="ms-admin-button ms-admin-outline">
                    Logout
                </button>
            </form>
        </header>

        @if ($selectedUser)
            <section class="ms-admin-card">
                <h2>Detail User #{{ $selectedUser->id }}</h2>

                <div class="ms-admin-detail">
                    <p><strong>Nama:</strong> {{ $selectedUser->name }}</p>
                    <p><strong>Email:</strong> {{ $selectedUser->email }}</p>
                    <p><strong>Nomor Telepon:</strong> {{ $selectedUser->phone ?? '-' }}</p>
                    <p><strong>Role:</strong> {{ $selectedUser->role }}</p>
                    <p>
                        <strong>Status:</strong>
                        {{ (int) $selectedUser->is_active === 1 ? 'Aktif' : 'Nonaktif' }}
                    </p>
                </div>

                <a href="{{ route('admin.internal') }}" class="ms-admin-link">
                    Tutup Detail
                </a>
            </section>
        @endif

        <section class="ms-admin-card">
            <h2>Daftar User & Pelanggan</h2>

            <div class="ms-admin-table-wrap">
                <table class="ms-admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->phone ?? '-' }}</td>
                                <td>{{ $item->role }}</td>
                                <td>
                                    @if ((int) $item->is_active === 1)
                                        <span class="ms-admin-badge ms-admin-active">Aktif</span>
                                    @else
                                        <span class="ms-admin-badge ms-admin-inactive">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a class="ms-admin-link"
                                       href="{{ route('admin.internal', ['user_id' => $item->id]) }}">
                                        Detail
                                    </a>
                                    |
                                    <a class="ms-admin-link"
                                       href="{{ url('/api/users/' . $item->id) }}"
                                       target="_blank">
                                        GET JSON
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center;">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

</div>

</body>
</html>