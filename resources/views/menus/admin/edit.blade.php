@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
<div class="topbar">
    <h1>Edit Menu: {{ $menu->name }}</h1>
    <a class="btn" href="{{ route('admin.menus.index') }}">Kembali</a>
</div>

<div class="card">
    <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('menus.admin._form')
        <div class="actions" style="margin-top: 18px;">
            <button class="btn btn-primary" type="submit">Update Menu</button>
            <a class="btn" href="{{ route('admin.menus.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection