@extends('layouts.app')

@section('title', 'Tambah Menu')

@section('content')
<div class="topbar">
    <h1>Tambah Menu Baru</h1>
    <a class="btn" href="{{ route('admin.menus.index') }}">Kembali</a>
</div>

<div class="card">
    <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('menus.admin._form')
        <div class="actions" style="margin-top: 18px;">
            <button class="btn btn-primary" type="submit">Simpan Menu</button>
            <a class="btn" href="{{ route('admin.menus.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection