@extends('layouts.admin')

@section('title', 'Edit Kategori — Admin Jelajah Cirebon')
@section('page_title', 'Edit Kategori')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories._form', ['category' => $category])
        </form>
    </div>
@endsection
