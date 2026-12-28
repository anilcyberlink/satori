<div class="sid_bvijay mb10">
    <h4>Multiple Banners</h4>
    <div class="hd_show_con">
        <input type="file"
            id="multi_banners"
            name="multi_banners[]"
            multiple
            accept="image/jpeg,image/png,image/webp">

        {{-- Newly selected images --}}
        <div id="selected-banners" class="multi-banner-selected-list"></div>

        {{-- Existing saved images --}}
        <div id="existing-multi-banners" class="multi-banner-existing-list">
            @foreach ($data->multiBanners as $multiBanner)
                <div class="multi-banner-existing-item multi-banner-id{{ $multiBanner->id }}">
                    <span>
                        <img src="{{ asset('uploads/original/' . $multiBanner->image) }}"
                            alt="{{ $multiBanner->title }}"
                            width="45"
                            height="45"
                            style="object-fit: cover; margin-right: 8px;">
                        {{ $multiBanner->title }}
                    </span>

                    <button type="button"
                        class="multi-banner-delete-existing"
                        data-id="{{ $multiBanner->id }}">
                        X
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>