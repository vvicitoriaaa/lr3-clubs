@extends('layouts.app')

@section('content')
    <h1 class="text-center mb-4">Каталог футбольных клубов</h1>

    <div class="text-end mb-3">
        <a href="{{ route('clubs.create') }}" class="btn btn-primary">Добавить</a>
    </div>

    <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxxl-5 justify-content-center" id="cardsContainer">
        @forelse ($clubs as $club)
            <div class="col">
                <div class="card h-100">
                    <div class="card-image-wrapper">
                        @if ($club->image_url)
                            <img src="{{ $club->image_url }}" class="card-img-top img-fluid" alt="{{ $club->name }}">
                        @else
                            <span class="fs-1">⚽</span>
                        @endif
                        <span class="card-type">ФК</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $club->name }}</h5>
                        <p class="card-text">
                            Страна: {{ $club->country }}<br>
                            Год основания: {{ $club->founded_at->format('Y') }}<br>
                            Президент: {{ $club->leader }}
                        </p>
                        <div class="d-flex flex-wrap gap-2 mt-auto">
                            <button type="button" class="btn btn-primary details-btn"
                                    data-url="{{ route('clubs.show', $club) }}"
                                    data-name="{{ $club->name }}">Подробнее</button>
                            <a href="{{ route('clubs.edit', $club) }}" class="btn btn-secondary">Изменить</a>
                            <form method="POST" action="{{ route('clubs.destroy', $club) }}"
                                  onsubmit="return confirm('Удалить клуб?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Клубов пока нет. Нажмите «Добавить».</p>
        @endforelse
    </div>

    <div class="modal fade" id="clubModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="clubModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="clubModalBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <button type="button" class="btn btn-primary load-btn">Загрузить</button>
                </div>
            </div>
        </div>
    </div>
@endsection
