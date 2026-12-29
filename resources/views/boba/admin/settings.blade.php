@extends('boba.admin.page')

@section('content')
<div class="boba-admin">
    <div class="boba-admin-header">
        <h1>Рекламный блок</h1>
        <a href="{{ route('boba.admin.logout') }}" class="boba-admin-logout">Выйти</a>
    </div>

    @if(session('success'))
        <div class="boba-admin-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('boba.admin.settings.save') }}" method="post" enctype="multipart/form-data" class="boba-admin-form">
        @csrf

        <div class="boba-admin-field">
            <label for="name">Название</label>
            <input id="name" type="text" name="name" value="{{ $name }}" placeholder="Заголовок рекламного блока">
        </div>

        <div class="boba-admin-field">
            <label for="description">Описание</label>
            <textarea id="description" name="description" rows="4" placeholder="Текст описания">{{ $description }}</textarea>
        </div>

        <div class="boba-admin-field">
            <label>Картинка</label>
            @if($image)
                <div class="boba-admin-image-preview">
                    <img src="{{ $imagePublic }}" alt="Превью">
                    <button type="submit" name="delete_image" value="1" class="boba-admin-delete-btn">Удалить</button>
                </div>
            @endif
            <input type="file" name="new_image" accept="image/*">
        </div>

        <div class="boba-admin-field">
            <label for="link">Ссылка «Записаться»</label>
            <input id="link" type="url" name="link" value="{{ $link }}" placeholder="https://...">
        </div>

        <div class="boba-admin-field boba-admin-checkbox">
            <label>
                <input type="checkbox" name="show_link" value="1" {{ $showLink ? 'checked' : '' }}>
                Показывать кнопку «Записаться»
            </label>
        </div>

        <div class="boba-admin-field boba-admin-checkbox">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ $isActive ? 'checked' : '' }}>
                Блок активен
            </label>
        </div>

        <button type="submit" class="boba-admin-save">Сохранить</button>
    </form>
</div>
@endsection
