{{-- Общая форма для добавления и редактирования --}}
<div class="mb-3">
    <label for="name" class="form-label">Название</label>
    <input type="text" id="name" name="name" maxlength="255" required
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $club->name) }}">
    <div class="invalid-feedback">@error('name') {{ $message }} @else Введите название @enderror</div>
</div>

<div class="mb-3">
    <label for="country" class="form-label">Страна</label>
    <input type="text" id="country" name="country" maxlength="255" required
           class="form-control @error('country') is-invalid @enderror"
           value="{{ old('country', $club->country) }}">
    <div class="invalid-feedback">@error('country') {{ $message }} @else Введите страну @enderror</div>
</div>

<div class="mb-3">
    <label for="founded_at" class="form-label">Дата основания</label>
    <input type="date" id="founded_at" name="founded_at" max="{{ date('Y-m-d') }}" required
           class="form-control @error('founded_at') is-invalid @enderror"
           value="{{ old('founded_at', $club->founded_at?->format('Y-m-d')) }}">
    <div class="invalid-feedback">@error('founded_at') {{ $message }} @else Выберите дату @enderror</div>
</div>

<div class="mb-3">
    <label for="leader" class="form-label">Руководитель</label>
    <input type="text" id="leader" name="leader" maxlength="255" required
           class="form-control @error('leader') is-invalid @enderror"
           value="{{ old('leader', $club->leader) }}">
    <div class="invalid-feedback">@error('leader') {{ $message }} @else Введите руководителя @enderror</div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Описание</label>
    <textarea id="description" name="description" rows="4" required
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $club->description) }}</textarea>
    <div class="invalid-feedback">@error('description') {{ $message }} @else Введите описание @enderror</div>
</div>

<div class="mb-3">
    <label for="trophies" class="form-label">Достижения</label>
    <textarea id="trophies" name="trophies" rows="3"
              class="form-control @error('trophies') is-invalid @enderror">{{ old('trophies', $club->trophies) }}</textarea>
    <div class="form-text">Каждое достижение с новой строки</div>
    @error('trophies') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Картинка (логотип)</label>
    @if ($club->image_url)
        <div class="mb-2"><img src="{{ $club->image_url }}" alt="" class="current-image"></div>
    @endif
    <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
           class="form-control @error('image') is-invalid @enderror"
           {{ $club->exists ? '' : 'required' }}>
    <div class="invalid-feedback">@error('image') {{ $message }} @else Выберите картинку @enderror</div>
</div>

<button type="submit" class="btn btn-primary">{{ $club->exists ? 'Сохранить' : 'Добавить' }}</button>
<a href="{{ route('clubs.index') }}" class="btn btn-secondary">Отмена</a>
