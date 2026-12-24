<div id="related-faq-grid"
    class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 gap-7 lg:gap-8">

    @forelse ($posts as $row)
        <article
            class="related-faq-card group overflow-hidden rounded-lg bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
            data-related-faq data-title="{{ $row->post_title }}" data-category="{{ $row->uri }}"
            data-date="{{ $row->created_at }}">

            <a href="{{ route('page.pagedetail', ['parentUri' => $data->uri, 'uri' => $row->uri]) }}"
                class="flex h-full flex-col" aria-label="Read {{ $row->post_title }}">

                <div class="relative h-[270px] shrink-0 overflow-hidden bg-slate-100">
                    <img src="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/document-placeholder.webp') }}"
                        alt="{{ $row->post_title }}" loading="lazy" decoding="async"
                        class="h-full w-full object-cover opacity-90 transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-white/30" aria-hidden="true"></div>

                    @if ($row->sub_title)
                        <span class="absolute left-3 top-3 rounded-full bg-[var(--text-primary)] px-2 py-1 text-[13px] font-semibold capitalize tracking-wide text-white">
                            {{ $row->sub_title }}
                        </span>
                    @endif
                </div>

                <div class="flex-1 bg-white px-4 py-3.5">
                    <div class="flex items-center gap-3 text-sm font-normal text-black sm:text-[15px]">
                        <span class="flex items-center gap-1.5">
                            <i class="fa-regular fa-calendar text-[var(--teal-brand)]" aria-hidden="true"></i>
                            {{ $row->created_at->format('Y-m-d') }}
                        </span>
                        <span class="h-1 w-1 rounded-full bg-slate-300" aria-hidden="true"></span>
                        @if($row->author)
                            <!-- Author -->
                            <i class="fa-regular fa-user text-[var(--teal-brand)] text-base" aria-hidden="true"></i>
                            {{ $row->author }}
                        @endif
                    </div>

                    <h3 class="mt-2 line-clamp-2 min-h-[2.5em] text-2xl font-semibold capitalize leading-tight tracking-wide text-[var(--teal-brand)] transition group-hover:text-[var(--figma-navy)] sm:text-[25px]">
                        {{ $row->post_title }}
                    </h3>
                </div>
            </a>
        </article>
    @empty
        <div class="col-span-full rounded-lg bg-white px-5 py-12 text-center shadow-sm">
            <i class="fa-regular fa-circle-question mb-3 text-3xl text-slate-400"></i>
            <h3 class="text-lg sm:text-xl font-semibold text-[var(--text-primary)]">No FAQs found</h3>
            <p class="mt-2 text-sm text-slate-500">Try searching with a different keyword.</p>
        </div>
    @endforelse
</div>

@if ($posts->hasPages())
    <div class="mt-8">
        {{ $posts->links('themes.default.common.pagination') }}
    </div>
@endif
