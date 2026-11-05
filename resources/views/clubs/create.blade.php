@extends('layouts.app')

@section('title', 'Новый клуб')

@section('content')
    <h1 class="text-center mb-4">Новый клуб</h1>

    <form method="POST" action="{{ route('clubs.store') }}" enctype="multipart/form-data"
          class="form-card needs-validation" novalidate>
        @csrf
        @include('clubs._form', ['club' => new \App\Models\Club()])
    </form>
@endsection
