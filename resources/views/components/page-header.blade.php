<section class="page-hero">
    <div class="pattern pattern-soft"></div>

    <div class="container relative">
        <span class="eyebrow">
            {{ site('site.brand_title') }} {{ site('site.brand_sub') }}
        </span>

        <h1>
            {{ $title }}
        </h1>

        @isset($description)
            <p>
                {{ $description }}
            </p>
        @endisset
    </div>
</section>
