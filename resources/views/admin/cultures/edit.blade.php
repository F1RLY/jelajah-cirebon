@extends('layouts.admin')

@section('title', 'Edit Budaya — Admin Jelajah Cirebon')
@section('page_title', 'Edit Budaya')

@section('content')
    <div class="max-w-4xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.cultures.update', $culture) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.cultures._form', ['culture' => $culture])
        </form>
    </div>
@endsection
