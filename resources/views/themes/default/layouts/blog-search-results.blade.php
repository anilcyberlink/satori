@forelse ($recent as $row)
    <article class="group">
        <a href="{{ route('page.blogdetail', $row->uri) }}" class="flex gap-3.5">
            <div class="relative h-[103px] w-[184px] shrink-0 overflow-hidden rounded-md bg-slate-200">
                <img src="{{ $row->thumbnail ? asset('uploads/blogs/' . $row->thumbnail) : asset('theme-assets/default.jpg') }}"
                    alt="{{ $row->title }}" width="500" height="300" loading="lazy" decoding="async"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
            </div>
            <div class="min-w-0">
                <time datetime="{{ $row->blog_date }}" class="text-[17px] font-normal text-black">
                    <i class="fa-regular fa-calendar text-[var(--teal-brand)]" aria-hidden="true"></i>
                    {{ $row->blog_date }}
                </time>
                <h3 class="mt-1 line-clamp-2 text-lg font-semibold leading-[1.45] text-[var(--text-primary)] transition-colors group-hover:text-[var(--teal-brand)] sm:text-xl">
                    {{ $row->title }}
                </h3>
                @if ($row->blogType)
                    <span class="text-sm text-slate-500">{{ $row->blogType->title }}</span>
                @endif
            </div>
        </a>
    </article>
@empty
    <p class="py-6 text-center text-sm text-slate-500">No blogs found.</p>
@endforelse