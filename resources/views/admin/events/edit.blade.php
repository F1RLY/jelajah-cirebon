@extends('layouts.admin')

@section('title', 'Edit Agenda — Admin Jelajah Cirebon')
@section('page_title', 'Edit Agenda')

@section('content')
    <div class="max-w-4xl rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.events._form', ['event' => $event])
        </form>
    </div>
@endsection
