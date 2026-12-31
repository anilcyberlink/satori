
@extends('admin.master')

@section('title', 'Image Library')

@section('content')

<style>
    .media-library {
        padding-bottom: 30px;
    }

    .media-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .media-header h3 {
        font-size: 24px;
        font-weight: 700;
        color: #263445;
        margin: 0;
    }

    .media-header p {
        color: #8993a4;
        font-size: 13px;
        margin: 5px 0 0;
    }

    .media-stat-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,.025);
    }

    .media-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: #eef4ff;
        color: #3974d8;
        flex-shrink: 0;
    }

    .media-stat-card h4 {
        font-size: 21px;
        font-weight: 700;
        margin: 0;
        color: #263445;
    }

    .media-stat-card span {
        font-size: 12px;
        color: #929baa;
    }

    .media-filter-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(0,0,0,.025);
    }

    .media-filter-card label {
        font-size: 12px;
        font-weight: 600;
        color: #596579;
        margin-bottom: 7px;
    }

    .media-filter-card .form-control {
        height: 40px;
        border-radius: 6px;
        border: 1px solid #e3e7ed;
        box-shadow: none;
        font-size: 13px;
    }

    .media-filter-card .form-control:focus {
        border-color: #6c9de8;
    }

    .media-image-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 10px;
        margin-bottom: 16px;
        overflow: hidden;
        transition: all .2s ease;
    }

    .media-image-card:hover {
        border-color: #d6e0ee;
        box-shadow: 0 5px 18px rgba(30,50,80,.06);
    }

    .media-image-wrapper {
        background: #f6f8fb;
        border-radius: 8px;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 10px;
    }

    .media-image-wrapper img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        border-radius: 5px;
    }

    .media-image-info {
        padding: 12px 0 0;
    }

    .media-filename {
        font-size: 13px;
        font-weight: 600;
        color: #344054;
        word-break: break-all;
        line-height: 1.5;
    }

    .media-filepath {
        font-size: 11px;
        color: #98a1af;
        word-break: break-all;
        margin-top: 5px;
    }

    .media-status {
        display: inline-block;
        font-size: 10px;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 4px;
        margin-top: 8px;
    }

    .media-status.complete {
        color: #16845b;
        background: #e9f8f0;
    }

    .media-status.incomplete {
        color: #b7791f;
        background: #fff5df;
    }

    .media-form {
        padding-left: 20px;
        border-left: 1px solid #edf0f4;
    }

    .media-form label {
        color: #475467;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .media-form .form-control {
        border: 1px solid #e3e7ed;
        border-radius: 6px;
        box-shadow: none;
        font-size: 13px;
    }

    .media-form .form-control:focus {
        border-color: #6c9de8;
    }

    .media-save-btn {
        background: #326fd1;
        border: none;
        color: #fff;
        padding: 9px 17px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        transition: .2s;
    }

    .media-save-btn:hover {
        background: #245bb5;
        color: #fff;
    }

    .media-pagination {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 10px;
        padding: 15px 20px;
        margin-top: 20px;
    }

    .media-empty {
        background: #fff;
        border: 1px dashed #dce2ea;
        border-radius: 10px;
        text-align: center;
        padding: 55px 20px;
        color: #98a1af;
    }

    .media-empty i {
        font-size: 35px;
        margin-bottom: 15px;
    }

    @media(max-width:767px) {
        .media-form {
            padding-left: 0;
            border-left: 0;
            border-top: 1px solid #edf0f4;
            padding-top: 18px;
            margin-top: 15px;
        }

        .media-image-wrapper {
            height: 160px;
        }

        .media-stat-card {
            padding: 15px;
        }
    }
</style>

<div class="container-fluid media-library">

    {{-- Header --}}
    <div class="media-header">
        <div>
            <h3><i class="fa fa-images text-primary"></i> Image Library</h3>
            <p>Manage image captions and alternative text for your website.</p>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa fa-check-circle"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row">

        <div class="col-md-4">
            <div class="media-stat-card">
                <div class="media-stat-icon">
                    <i class="fa fa-images"></i>
                </div>
                <div>
                    <h4>{{ $media->total() }}</h4>
                    <span>
                        {{ request()->filled('search') || request()->filled('filter') ? 'Matching Images' : 'Total Images' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="media-stat-card">
                <div class="media-stat-icon" style="background:#fff5e8;color:#d98b24;">
                    <i class="fa fa-align-left"></i>
                </div>
                <div>
                    <h4>{{ $media->where(fn($item) => empty($item->caption))->count() }}</h4>
                    <span>Missing Captions on This Page</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="media-stat-card">
                <div class="media-stat-icon" style="background:#eaf8f1;color:#209b68;">
                    <i class="fa fa-universal-access"></i>
                </div>
                <div>
                    <h4>{{ $media->where(fn($item) => empty($item->alt_text))->count() }}</h4>
                    <span>Missing Alt Text on This Page</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Search and Filter --}}
    <div class="media-filter-card">

        <form action="{{ route('admin.media.index') }}" method="GET">

            <div class="row align-items-end">

                <div class="col-md-5 mb-2">
                    <label>Search Images</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white">
                                <i class="fa fa-search text-muted"></i>
                            </span>
                        </div>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Filename, caption or alt text..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                <div class="col-md-3 mb-2">
                    <label>Filter</label>
                    <select name="filter" class="form-control">
                        <option value="">All Images</option>
                        <option value="missing_caption"
                            @selected(request('filter') == 'missing_caption')>
                            Missing Caption
                        </option>
                        <option value="missing_alt"
                            @selected(request('filter') == 'missing_alt')>
                            Missing Alt Text
                        </option>
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <label>Per Page</label>
                    <select name="per_page" class="form-control">
                        <option value="20" @selected($perPage == 20)>20 Images</option>
                        <option value="50" @selected($perPage == 50)>50 Images</option>
                        <option value="100" @selected($perPage == 100)>100 Images</option>
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fa fa-filter"></i> Apply
                    </button>
                    <a href="{{ route('admin.media.index') }}"
                       class="btn btn-light btn-block border">
                        Reset Filters
                    </a>
                </div>

            </div>

        </form>

    </div>

    {{-- Image Count --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">

        <div>
            <strong style="font-size:14px;color:#344054;">
                Image Details
            </strong>
            <span class="text-muted ml-2" style="font-size:12px;">
                {{ $media->total() }} images found
            </span>
        </div>

        @if($media->total() > 0)
            <small class="text-muted">
                Showing {{ $media->firstItem() }}–{{ $media->lastItem() }}
                of {{ $media->total() }}
            </small>
        @endif

    </div>

    {{-- Image Cards --}}
    @forelse($media as $item)

        @php
            $hasCaption = !empty(trim($item->caption ?? ''));
            $hasAlt = !empty(trim($item->alt_text ?? ''));
            $disk = Storage::disk(config('lfm.disk', 'public'));
            $imageExists = $disk->exists($item->file_path);
        @endphp

        <div class="media-image-card">

            <div class="card-body p-3">

                <div class="row align-items-center">

                    {{-- Image Preview --}}
                    <div class="col-md-3 mb-3 mb-md-0">

                        <div class="media-image-wrapper">

                            @if($imageExists)

                                <img
                                    src="{{ $disk->url($item->file_path) }}"
                                    alt="{{ $item->alt_text ?? '' }}"
                                    loading="lazy"
                                >

                            @else

                                <div class="text-center text-danger">
                                    <i class="fa fa-image fa-2x"></i>
                                    <p class="small mt-2 mb-0">Image not found</p>
                                </div>

                            @endif

                        </div>

                        <div class="media-image-info">

                            <div class="media-filename">
                                {{ basename($item->file_path) }}
                            </div>

                            {{-- <div class="media-filepath">
                                {{ $item->file_path }}
                            </div> --}}

                            @if($hasCaption && $hasAlt)
                                <span class="media-status complete">
                                    <i class="fa fa-check-circle"></i>
                                    Metadata Complete
                                </span>
                            @else
                                <span class="media-status incomplete">
                                    <i class="fa fa-exclamation-circle"></i>
                                    Metadata Incomplete
                                </span>
                            @endif

                        </div>

                    </div>

                    {{-- Metadata Form --}}
                    <div class="col-md-9">

                        <form action="{{ route('admin.media.update', $item->id) }}"
                              method="POST"
                              class="media-form">

                            @csrf
                            @method('PUT')

                            {{-- Caption --}}
                            <div class="form-group">

                                <label>
                                    <i class="fa fa-align-left text-muted"></i>
                                    Image Caption
                                    <span class="text-muted font-weight-normal">
                                        (Optional)
                                    </span>
                                </label>

                                <textarea
                                    name="caption"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Enter a caption to display with this image..."
                                >{{ $item->caption }}</textarea>

                            </div>

                            {{-- Alt Text --}}
                            <div class="form-group">

                                <label>
                                    <i class="fa fa-universal-access text-muted"></i>
                                    Alternative Text (Alt)
                                    <span class="text-muted font-weight-normal">
                                        (For SEO and accessibility)
                                    </span>
                                </label>

                                <input
                                    type="text"
                                    name="alt_text"
                                    class="form-control"
                                    placeholder="Describe what is visible in this image..."
                                    value="{{ $item->alt_text }}"
                                >

                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap">

                                <small class="text-muted mb-2">
                                    <i class="fa fa-info-circle"></i>
                                    Remember to save your changes.
                                </small>

                                <button type="submit" class="media-save-btn">
                                    <i class="fa fa-save"></i>
                                    Save Changes
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="media-empty">
            <i class="fa fa-folder-open d-block"></i>
            <h5>No Images Found</h5>
            <p class="mb-0">
                Try changing your search or filter criteria.
            </p>
        </div>

    @endforelse

    {{-- Pagination --}}
    @if($media->hasPages())

        <div class="media-pagination">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div class="text-muted mb-2" style="font-size:12px;">
                    Page {{ $media->currentPage() }}
                    of {{ $media->lastPage() }}
                </div>

                <div>
                    {{ $media->links() }}
                </div>

            </div>

        </div>

    @endif

</div>

@endsection
