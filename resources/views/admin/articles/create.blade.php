@extends('layouts.admin')

@section('title', 'Tambah Berita — Admin Jelajah Cirebon')
@section('page_title', 'Tambah Berita')

@section('content')
    <div class="max-w-4xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.articles._form')
        </form>
    </div>
@endsection
