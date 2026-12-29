<div class="boba-admin">
    <div class="boba-admin-header">
        <h1>Рекламный блок</h1>
        <a href="{{ route('boba.admin.logout') }}" class="boba-admin-logout">Выйти</a>
    </div>

    @if($successMessage)
        <div class="boba-admin-success">{{ $successMessage }}</div>
    @endif

    <form wire:submit="save" class="boba-admin-form">
        <div class="boba-admin-field">
            <label for="ad_name">Название</label>
            <input id="ad_name" type="text" wire:model="ad_name" placeholder="Заголовок рекламного блока">
        </div>

        <div class="boba-admin-field">
            <label for="ad_description">Описание</label>
            <textarea id="ad_description" wire:model="ad_description" rows="4" placeholder="Текст описания"></textarea>
        </div>

        <div class="boba-admin-field">
            <label>Картинка</label>
            @if($ad_image)
                <div class="boba-admin-image-preview">
                    <img src="{{ asset($ad_image) }}" alt="Превью">
                    <button type="button" wire:click="deleteImage" class="boba-admin-delete-btn">Удалить</button>
                </div>
            @endif
            <input type="file" wire:change="newImage" accept="image/*">
        </div>

        <div class="boba-admin-field">
            <label for="ad_link">Ссылка «Записаться»</label>
            <input id="ad_link" type="url" wire:model="ad_link" placeholder="https://...">
        </div>

        <div class="boba-admin-field boba-admin-checkbox">
            <label>
                <input type="checkbox" wire:model="ad_show_link">
                Показывать кнопку «Записаться»
            </label>
        </div>

        <div class="boba-admin-field boba-admin-checkbox">
            <label>
                <input type="checkbox" wire:model="is_active">
                Блок активен
            </label>
        </div>

        <button type="submit" class="boba-admin-save">Сохранить</button>
    </form>
</div>

<style>
    .boba-admin {
        max-width: 700px;
        margin: 40px auto;
        padding: 0 20px;
        font-family: system-ui, -apple-system, sans-serif;
    }
    .boba-admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    .boba-admin-header h1 {
        font-size: 24px;
        margin: 0;
    }
    .boba-admin-logout {
        color: #666;
        text-decoration: none;
        font-size: 14px;
    }
    .boba-admin-logout:hover {
        color: #000;
    }
    .boba-admin-success {
        background: #d4edda;
        color: #155724;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
    .boba-admin-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .boba-admin-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .boba-admin-field label {
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }
    .boba-admin-field input[type="text"],
    .boba-admin-field input[type="url"],
    .boba-admin-field textarea {
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
    }
    .boba-admin-field input[type="file"] {
        font-size: 14px;
    }
    .boba-admin-checkbox label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: normal;
        cursor: pointer;
    }
    .boba-admin-image-preview {
        margin-bottom: 10px;
    }
    .boba-admin-image-preview img {
        max-width: 300px;
        max-height: 200px;
        border-radius: 6px;
        display: block;
    }
    .boba-admin-delete-btn {
        margin-top: 8px;
        background: #dc3545;
        color: #fff;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
    }
    .boba-admin-save {
        background: #007bff;
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        align-self: flex-start;
    }
    .boba-admin-save:hover {
        background: #0056b3;
    }
</style>
