<p>{{ $club->description }}</p>

@if ($club->trophies)
    <button type="button" class="btn btn-secondary"
            data-bs-toggle="popover" data-bs-html="true"
            data-bs-title="Достижения"
            data-bs-content="{{ nl2br(e($club->trophies)) }}">
        Наведи для информации
    </button>
@endif
