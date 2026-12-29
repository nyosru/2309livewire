@extends('boba.admin.page')

@section('title', $ad->exists ? 'Редактировать блок' : 'Добавить блок')

@section('content')
<div class="boba-admin">
    <div class="boba-admin-header">
        <h1>{{ $ad->exists ? 'Редактировать блок' : 'Добавить блок' }}</h1>
        <a href="{{ route('boba.admin.index') }}" class="boba-admin-logout">← Назад</a>
    </div>

    @if(session('success'))
        <div class="boba-admin-success">{{ session('success') }}</div>
    @endif

    <form action="{{ $ad->exists ? route('boba.admin.update', $ad) : route('boba.admin.store') }}"
          method="post" enctype="multipart/form-data" class="boba-admin-form">
        @csrf
        @if($ad->exists) @method('PUT') @endif

        <div class="boba-admin-field">
            <label for="ad_name">Название</label>
            <input id="ad_name" type="text" name="ad_name" value="{{ old('ad_name', $ad->ad_name ?? '') }}" placeholder="Заголовок рекламного блока">
            @error('ad_name')<span class="boba-admin-error">{{ $message }}</span>@enderror
        </div>

        <div class="boba-admin-field">
            <label for="ad_description">Описание</label>
            <textarea id="ad_description" name="ad_description" rows="4" placeholder="Текст описания">{{ old('ad_description', $ad->ad_description ?? '') }}</textarea>
            @error('ad_description')<span class="boba-admin-error">{{ $message }}</span>@enderror
        </div>

        <div class="boba-admin-field">
            <label>Картинка</label>

            <div id="image-preview-container" class="boba-admin-image-preview">
                @if($ad->ad_image_path)
                    <img id="image-preview" src="{{ asset($ad->ad_image_path) }}" alt="Превью">
                @else
                    <img id="image-preview" style="display:none;">
                @endif
            </div>

            <select id="ad_image_path" name="ad_image_path" onchange="showSelectPreview(this.value)">
                <option value="">— Не выбрано —</option>
                <option value="/boba/services/fears.webp" {{ old('ad_image_path', $ad->ad_image_path ?? '') == '/boba/services/fears.webp' ? 'selected' : '' }}>fears.webp</option>
                <option value="/boba/services/confidence.webp" {{ old('ad_image_path', $ad->ad_image_path ?? '') == '/boba/services/confidence.webp' ? 'selected' : '' }}>confidence.webp</option>
                <option value="/boba/services/stress.webp" {{ old('ad_image_path', $ad->ad_image_path ?? '') == '/boba/services/stress.webp' ? 'selected' : '' }}>stress.webp</option>
                <option value="/boba/services/emotions.webp" {{ old('ad_image_path', $ad->ad_image_path ?? '') == '/boba/services/emotions.webp' ? 'selected' : '' }}>emotions.webp</option>
            </select>

            <small class="boba-admin-hint">Или загрузите свою картинку:</small>
            <input type="file" id="new_image" name="new_image" accept="image/*" onchange="showFilePreview(this)">
            @error('new_image')<span class="boba-admin-error">{{ $message }}</span>@enderror
        </div>

        <div class="boba-admin-field">
            <label for="ad_link">Ссылка «Записаться»</label>
            <input id="ad_link" type="url" name="ad_link" value="{{ old('ad_link', $ad->ad_link ?? '') }}" placeholder="https://...">
            @error('ad_link')<span class="boba-admin-error">{{ $message }}</span>@enderror
        </div>

        <div class="boba-admin-field boba-admin-checkbox">
            <label>
                <input type="checkbox" name="ad_show_link" value="1" {{ old('ad_show_link', $ad->ad_show_link ?? false) ? 'checked' : '' }}>
                Показывать кнопку «Записаться»
            </label>
        </div>

        <div class="boba-admin-field boba-admin-checkbox">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $ad->is_active ?? true) ? 'checked' : '' }}>
                Блок активен
            </label>
        </div>

        <button type="submit" class="boba-admin-save">{{ $ad->exists ? 'Сохранить' : 'Создать' }}</button>
    </form>
</div>

<script>
function showSelectPreview(path) {
    var img = document.getElementById('image-preview');
    if (path) {
        img.src = '/' + path.replace(/^\//, '');
        img.style.display = 'block';
    } else {
        img.style.display = 'none';
    }
}

function showFilePreview(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('image-preview');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
