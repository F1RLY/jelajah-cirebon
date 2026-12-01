@extends('layouts.admin')

@section('title', 'Tambah Kuliner — Admin Jelajah Cirebon')
@section('page_title', 'Tambah Kuliner')

@section('content')
    <div class="max-w-4xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.culinary.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.culinary._form')
        </form>
    </div>
@endsection
