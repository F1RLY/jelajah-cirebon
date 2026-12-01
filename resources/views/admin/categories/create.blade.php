@extends('layouts.admin')

@section('title', 'Tambah Kategori — Admin Jelajah Cirebon')
@section('page_title', 'Tambah Kategori')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories._form')
        </form>
    </div>
@endsection
