<div>
    @php
        if (!$ad || !$ad->ad_name) {
            return;
        }
    @endphp

    <section class="boba-ad-banner" aria-label="Рекламный блок">
    <div class="boba-ad-inner">
        @if($ad->ad_image)
            <div class="boba-ad-image">
                <img src="{{ asset($ad->ad_image) }}" alt="{{ e($ad->ad_name) }}">
            </div>
        @endif
        <div class="boba-ad-content">
            <h2 class="boba-ad-title">{{ e($ad->ad_name) }}</h2>
            @if($ad->ad_description)
                <p class="boba-ad-description">{{ e($ad->ad_description) }}</p>
            @endif
            @if($ad->ad_show_link && $ad->ad_link)
                <a href="{{ e($ad->ad_link) }}" class="boba-ad-cta">Записаться <span>↗</span></a>
            @endif
        </div>
    </div>
</section>
    </div>
</div>

<style>
    .boba-ad-banner {
        background: linear-gradient(135deg, rgba(0,0,0,0.6), rgba(0,0,0,0.3));
        color: #fff;
        padding: 24px 20px;
        margin-bottom: 0;
    }
    .boba-ad-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 20px;
    }
    .boba-ad-image {
        flex: 0 0 auto;
    }
    .boba-ad-image img {
        max-width: 120px;
        max-height: 120px;
        border-radius: 8px;
        object-fit: cover;
    }
    .boba-ad-content {
        flex: 1;
        min-width: 200px;
    }
    .boba-ad-title {
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 8px;
        line-height: 1.3;
    }
    .boba-ad-description {
        font-size: 14px;
        margin: 0 0 12px;
        line-height: 1.5;
        opacity: 0.9;
    }
    .boba-ad-cta {
        display: inline-block;
        background: rgba(255,255,255,0.15);
        color: #fff;
        padding: 8px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        border: 1px solid rgba(255,255,255,0.3);
        transition: background 0.2s;
    }
    .boba-ad-cta:hover {
        background: rgba(255,255,255,0.25);
    }
    @media (max-width: 600px) {
        .boba-ad-inner {
            flex-direction: column;
            text-align: center;
        }
        .boba-ad-title {
            font-size: 18px;
        }
    }
</style>
