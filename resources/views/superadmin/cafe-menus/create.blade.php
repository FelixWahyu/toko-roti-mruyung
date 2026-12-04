@extends('layouts.superadmin-app')
@section('content')
    <div class="text-xs mb-3 text-gray-500">
        <a href="{{ route('admin.cafe-menus.index') }}" class="hover:text-gray-900">Daftar Menu Cafe</a>
        <span class="mx-1.5 text-gray-400">/</span>
        <span class="text-gray-800 font-medium">Tambah Menu</span>
    </div>
    <h1 class="text-2xl font-bold text-gray-900 tracking-tight mb-6">Tambah Menu Cafe Baru</h1>
    <div class="bg-white p-6 rounded-sm border border-gray-200">
        <form action="{{ route('admin.cafe-menus.store') }}" method="POST" enctype="multipart/form-data">
            @include('superadmin.cafe-menus._form', ['submitButtonText' => 'Tambah Menu'])
        </form>
    </div>
@endsection
