@extends('layouts.admin')

@section('title', 'Edit Kuliner — Admin Jelajah Cirebon')
@section('page_title', 'Edit Kuliner')

@section('content')
    <div class="max-w-4xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.culinary.update', $culinary) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.culinary._form', ['culinary' => $culinary])
        </form>
    </div>
@endsection
