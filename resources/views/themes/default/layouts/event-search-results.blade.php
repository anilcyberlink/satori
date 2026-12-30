
<div id="event-results-grid" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

    @forelse ($posts as $event)
        @php
            $eventDate = $event->sub_title ?: (
                $event->created_at ? $event->created_at->format('Y-m-d') : ''
            );

            $eventImage = $event->page_thumbnail
                ? asset('uploads/medium/' . $event->page_thumbnail)
                : asset('theme-assets/document-placeholder.webp');

            $eventStatus = strtolower(trim($event->author ?? ''));
        @endphp

        <a
            href="{{ route('page.pagedetail', [
                'parentUri' => $data->uri,
                'uri' => $event->uri
            ]) }}"
            class="group flex min-w-0 flex-col overflow-hidden rounded-xl border border-[#c5dce7] bg-[#0B3853] shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
            aria-label="View event: {{ $event->post_title }}">

            <!-- IMAGE -->
            <div class="relative aspect-[4/3] overflow-hidden bg-slate-200">
                <img
                    src="{{ $eventImage }}"
                    alt="{{ $event->post_title }}"
                    loading="lazy"
                    decoding="async"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">

                @if ($event->author)
                    <div class="absolute left-3 top-3">
                        <span class="inline-flex rounded-md px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider shadow-sm
                            {{ $eventStatus === 'ongoing' ? 'bg-emerald-500 text-white' : 'bg-white/95 text-[#0B3853]' }}">
                            {{ $event->author }}
                        </span>
                    </div>
                @endif
            </div>

            <!-- EVENT INFORMATION -->
            <div class="flex flex-1 flex-col p-4 text-white sm:p-5">

                @if ($eventDate)
                    <p class="flex items-center gap-2 text-xs font-medium text-white/75 sm:text-sm">
                        <i class="fa-regular fa-calendar-days text-[#8ed5ee]" aria-hidden="true"></i>
                        {{ $eventDate }}
                    </p>
                @endif

                <h3 class="mt-3 line-clamp-2 text-base font-bold uppercase leading-snug tracking-wide sm:text-lg">
                    {{ $event->post_title }}
                </h3>

                <div class="mt-auto flex items-center justify-between pt-5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-white/70">
                        View Detail
                    </span>

                    <span class="flex h-8 w-8 items-center justify-center rounded-full border border-white/30 transition-all duration-300 group-hover:border-white group-hover:bg-white group-hover:text-[#0B3853]">
                        <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                    </span>
                </div>
            </div>
        </a>

    @empty
        <div class="col-span-full rounded-xl border border-dashed border-[#a8c9d8] bg-white/60 px-5 py-14 text-center">
            <i class="fa-regular fa-calendar-xmark text-3xl text-[#0B3853]"></i>
            <h3 class="mt-4 text-lg font-bold text-[#0B3853]">No Events Found</h3>
            <p class="mt-2 text-sm text-slate-600">
                Try another search term or check back later.
            </p>
        </div>
    @endforelse

</div>

@if ($posts->hasPages())
    <div class="mt-8">
        {{ $posts->links('themes.default.common.pagination') }}
    </div>
@endif
