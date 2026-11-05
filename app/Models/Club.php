<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Club extends Model
{
    use SoftDeletes; // удаление помечает запись, а не стирает её

    // Какие поля можно заполнять через Club::create([...])
    protected $fillable = [
        'name',
        'country',
        'founded_at',
        'leader',
        'description',
        'trophies',
        'image',
    ];

    // Мутатор: перед записью в базу убираем лишние пробелы в названии
    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => trim($value),
        );
    }

    // Мутатор даты: из базы получаем объект даты (Carbon),
    // а в базу записываем строку вида 2026-11-05
    protected function foundedAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value) : null,
            set: fn ($value) => Carbon::parse($value)->toDateString(),
        );
    }

    // Готовая ссылка на картинку: $club->image_url
    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->image ? asset('storage/' . $this->image) : null
        );
    }
}
