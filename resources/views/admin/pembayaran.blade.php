<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Pembayaran — Mood Station</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font: 15px "Segoe UI", sans-serif;
            background: #f3f5f4;
            color: #18221e;
        }
        header {
            background: #232826;
            color: white;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; }
        .brand img { width: 40px; height: 40px; border-radius: 50%; }
        main { max-width: 1050px; margin: 28px auto; padding: 0 18px; }
        h1, h2 { margin: 0 0 12px; }
        h2 { font-size: 20px; }
        .muted { color: #68736e; }
        .card {
            background: white;
            border: 1px solid #dce1de;
            border-radius: 14px;
            padding: 22px;
            margin-top: 18px;
        }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        label { display: block; font-weight: 600; }
        input {
            display: block;
            width: 100%;
            margin-top: 6px;
            padding: 11px;
            border: 1px solid #cbd5d0;
            border-radius: 8px;
            font: inherit;
        }
        button, .btn {
            display: inline-block;
            background: #0c4a39;
            color: white;
            border: 0;
            border-radius: 8px;
            padding: 10px 15px;
            font: inherit;
            cursor: pointer;
            text-decoration: none;
        }
        button { margin-top: 16px; }
        button:hover, .btn:hover { background: #14634d; }
        .table { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8e5; }
        th { background: #f0f5f2; }
        .alert { padding: 12px; border-radius: 8px; background: #dcfce7; margin-top: 12px; }
        .error { background: #fee2e2; color: #991b1b; }
        @media (max-width: 650px) {
            .grid { grid-template-columns: 1fr; }
            header { flex-wrap: wrap; }
        }
    </style>
</head>
<body>
    <header>
        <div class="brand">
            <img src="{{ asset('images/moods-logo.png') }}" alt="Mood Station">
            Mood Station
        </div>
        <a class="btn" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </header>

    <main>
        <h1>Bukti Pembayaran</h1>
        <div class="muted">Kelola dan periksa bukti pembayaran pelanggan.</div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="card">
            <h2>Tambah Bukti Bayar</h2>
            <form action="{{ route('admin.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid">
                    <label>Kode pesanan
                        <input name="kode_pesanan" value="{{ old('kode_pesanan') }}" required>
                    </label>
                    <label>Nama pelanggan
                        <input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required>
                    </label>
                    <label>Nominal (Rp)
                        <input type="number" name="nominal" min="1" value="{{ old('nominal') }}" required>
                    </label>
                    <label>Foto bukti bayar
                        <input type="file" name="bukti_bayar" accept="image/*" required>
                    </label>
                </div>
                <button type="submit">Simpan Bukti Bayar</button>
            </form>
        </section>

        <section class="card">
            <h2>Daftar Pembayaran</h2>
            @if ($pembayarans->isEmpty())
                <p class="muted">Belum ada bukti pembayaran.</p>
            @else
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th><th>Pelanggan</th><th>Nominal</th><th>Status</th><th>Bukti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pembayarans as $pembayaran)
                                <tr>
                                    <td>{{ $pembayaran->kode_pesanan }}</td>
                                    <td>{{ $pembayaran->nama_pelanggan }}</td>
                                    <td>Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</td>
                                    <td>{{ ucfirst($pembayaran->status) }}</td>
                                    <td>
                                        <a class="btn" target="_blank" rel="noopener"
                                           href="{{ route('admin.pembayaran.bukti', $pembayaran->id) }}">
                                            Lihat Bukti
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>
</body>
</html>