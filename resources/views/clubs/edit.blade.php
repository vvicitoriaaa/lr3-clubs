@extends('layouts.app')

@section('title', 'Изменить клуб')

@section('content')
    <h1 class="text-center mb-4">Изменить клуб</h1>

    <form method="POST" action="{{ route('clubs.update', $club) }}" enctype="multipart/form-data"
          class="form-card needs-validation" novalidate>
        @csrf
        @method('PUT')
        @include('clubs._form')
    </form>
@endsection
