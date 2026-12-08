<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;

class ClubController extends Controller
{
    // Список всех клубов
    public function index()
    {
        $clubs = Club::orderBy('id')->get();

        return view('clubs.index', compact('clubs'));
    }

    // Страница с пустой формой
    public function create()
    {
        return view('clubs.create');
    }

    // Сохранение нового клуба
    public function store(Request $request)
    {
        $data = $this->validateClub($request, true);
        $data['image'] = $this->saveImage($request->file('image'));

        Club::create($data);

        return redirect()->route('clubs.index')->with('success', 'Клуб добавлен');
    }

    // Подробная информация. Для модального окна (ajax) отдаём только кусочек страницы
    public function show(Request $request, Club $club)
    {
        if ($request->ajax()) {
            return view('clubs._details', compact('club'));
        }

        return view('clubs.show', compact('club'));
    }

    // Страница с формой редактирования
    public function edit(Club $club)
    {
        return view('clubs.edit', compact('club'));
    }

    // Сохранение изменений
    public function update(Request $request, Club $club)
    {
        $data = $this->validateClub($request, false);

        if ($request->hasFile('image')) {
            // загрузили новую картинку: старую удаляем, новую сохраняем
            if ($club->image) {
                Storage::disk('public')->delete($club->image);
            }
            $data['image'] = $this->saveImage($request->file('image'));
        } else {
            // новую не загружали: оставляем старую
            unset($data['image']);
        }

        $club->update($data);

        return redirect()->route('clubs.index')->with('success', 'Изменения сохранены');
    }

    // Удаление (мягкое: запись остаётся в базе, но не показывается)
    public function destroy(Club $club)
    {
        $club->delete();

        return redirect()->route('clubs.index')->with('success', 'Клуб удалён');
    }

    // Проверка данных формы
    private function validateClub(Request $request, bool $imageRequired): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'founded_at' => 'required|date|before_or_equal:today',
            'leader' => 'required|string|max:255',
            'description' => 'required|string',
            'trophies' => 'nullable|string',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];

        $messages = [
            'required' => 'Поле «:attribute» нужно заполнить.',
            'max' => 'Поле «:attribute» слишком длинное.',
            'date' => 'Введите правильную дату.',
            'before_or_equal' => 'Дата не может быть в будущем.',
            'image' => 'Нужен файл-картинка.',
            'mimes' => 'Подходят только jpg, png и webp.',
            'image.max' => 'Файл слишком большой (не больше 5 МБ).',
        ];

        $attributes = [
            'name' => 'Название',
            'country' => 'Страна',
            'founded_at' => 'Дата основания',
            'leader' => 'Руководитель',
            'description' => 'Описание',
            'trophies' => 'Достижения',
            'image' => 'Картинка',
        ];

        return $request->validate($rules, $messages, $attributes);
    }

    // Уменьшаем картинку (не больше 400x400) и сохраняем в storage/app/public/clubs
    private function saveImage($file): string
    {
        $image = Image::decode($file)->scaleDown(width: 400, height: 400);

        $path = 'clubs/' . Str::uuid() . '.webp';
        Storage::disk('public')->put($path, (string) $image->encodeUsingFormat(Format::WEBP, quality: 85));

        return $path;
    }
}
