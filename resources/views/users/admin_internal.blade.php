<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Internal Admin — Moods Station</title>
    <link rel="stylesheet" href="{{ asset('css/moods-auth.css') }}">
</head>

<body style="padding:24px;font-family:system-ui,sans-serif;">

    <h2>Web Internal Admin — Data User & Pelanggan</h2>

    <p>
        Admin aktif: {{ $user->name }} ({{ $user->email }})
    </p>

    <form method="POST" action="{{ route('auth.logout') }}">
        @csrf
        <button type="submit" class="ms-btn-outline">
            Logout
        </button>
    </form>

    @if ($selectedUser)
        <h3>Detail User #{{ $selectedUser->id }}</h3>

        <p>Nama: {{ $selectedUser->name }}</p>
        <p>Email: {{ $selectedUser->email }}</p>
        <p>Nomor Telepon: {{ $selectedUser->phone ?? '-' }}</p>
        <p>Role: {{ $selectedUser->role }}</p>
        <p>
            Status:
            {{ (int) $selectedUser->is_active === 1 ? 'Aktif' : 'Nonaktif' }}
        </p>

        <a href="{{ route('admin.internal') }}">Tutup Detail</a>
    @endif

    <h3>Daftar User & Pelanggan</h3>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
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
                        {{ (int) $item->is_active === 1 ? 'Aktif' : 'Nonaktif' }}
                    </td>
                    <td>
                        <a href="{{ route('admin.internal', ['user_id' => $item->id]) }}">
                            Detail
                        </a>
                        |
                        <a href="{{ url('/api/users/' . $item->id) }}" target="_blank">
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

</body>
</html>