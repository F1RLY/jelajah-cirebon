@extends('layouts.admin')

@section('title', 'Tambah Agenda — Admin Jelajah Cirebon')
@section('page_title', 'Tambah Agenda')

@section('content')
    <div class="max-w-4xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.events._form')
        </form>
    </div>
@endsection
