@extends('layouts.admin')

@section('title', 'Edit Destinasi — Admin Jelajah Cirebon')
@section('page_title', 'Edit Destinasi')

@section('content')
    <div class="max-w-4xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.destinations.update', $destination) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.destinations._form', ['destination' => $destination])
        </form>
    </div>
@endsection
