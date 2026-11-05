@extends('layouts.app')

@section('title', $club->name)

@section('content')
    <h1 class="text-center mb-4">{{ $club->name }}</h1>

    <div class="form-card">
        @if ($club->image_url)
            <p><img src="{{ $club->image_url }}" alt="{{ $club->name }}" class="current-image"></p>
        @endif
        <p>
            Страна: {{ $club->country }}<br>
            Дата основания: {{ $club->founded_at->format('d.m.Y') }}<br>
            {{ $club->leader }}
        </p>

        @include('clubs._details')

        <p class="mt-3 mb-0">
            <a href="{{ route('clubs.index') }}" class="btn btn-secondary">К списку</a>
        </p>
    </div>
@endsection
