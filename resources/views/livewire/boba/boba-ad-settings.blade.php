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
                    <img src="{{ $adImagePublicPath }}" alt="Превью">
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
