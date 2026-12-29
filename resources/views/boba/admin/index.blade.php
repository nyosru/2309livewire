@extends('boba.admin.page')

@section('title', 'Рекламные блоки')

@section('content')
<div class="boba-admin">
    <div class="boba-admin-header">
        <h1>Рекламные блоки</h1>
        <a href="{{ route('boba.admin.create') }}" class="boba-admin-add-btn">＋ Добавить</a>
    </div>

    @if(session('success'))
        <div class="boba-admin-success">{{ session('success') }}</div>
    @endif

    <div class="boba-admin-list">
        @forelse($ads as $ad)
            <article class="boba-admin-card {{ $ad->is_active ? '' : 'is-hidden' }}">
                <div class="boba-admin-card-main">
                    @if($ad->ad_image)
                        <div class="boba-admin-card-image">
                            <img src="{{ asset($ad->ad_image) }}" alt="">
                        </div>
                    @endif
                    <div class="boba-admin-card-body">
                        <h2>{{ $ad->ad_name ?: '(без названия)' }}</h2>
                        @if($ad->ad_description)
                            <p class="boba-admin-card-desc">{{ $ad->ad_description }}</p>
                        @endif
                        @if($ad->ad_link)
                            <p class="boba-admin-card-link">Ссылка: <a href="{{ $ad->ad_link }}" target="_blank">{{ $ad->ad_link }}</a></p>
                        @endif
                        <div class="boba-admin-card-meta">
                            <span class="status-dot {{ $ad->is_active ? 'active' : 'inactive' }}">
                                {{ $ad->is_active ? 'Активен' : 'Скрыт' }}
                            </span>
                            @if($ad->ad_show_link)
                                <span class="status-dot">Кнопка видна</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="boba-admin-card-actions">
                    <a href="{{ route('boba.admin.edit', $ad) }}" class="boba-admin-btn">Редактировать</a>
                    <form action="{{ route('boba.admin.toggle', $ad) }}" method="post">
                        @csrf @method('PATCH')
                        <button type="submit" class="boba-admin-btn {{ $ad->is_active ? 'boba-admin-btn-secondary' : 'boba-admin-btn-primary' }}">
                            {{ $ad->is_active ? 'Скрыть' : 'Показать' }}
                        </button>
                    </form>
                    <form action="{{ route('boba.admin.destroy', $ad) }}" method="post" onsubmit="return confirm('Удалить блок «{{ addslashes($ad->ad_name ?? '') }}»?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="boba-admin-btn boba-admin-btn-danger">Удалить</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="boba-admin-empty">
                <h2>Рекламных блоков пока нет</h2>
                <p>Добавьте первый блок — он появится на сайте.</p>
                <a href="{{ route('boba.admin.create') }}" class="boba-admin-btn boba-admin-btn-primary">＋ Добавить блок</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
