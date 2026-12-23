@extends('admin.master')
@section('title', 'Edit Blog')
@section('breadcrumb')
    <a href="{{ route('blogs.index') }}" class="btn btn-primary btn-sm">List</a>
@endsection
@section('content')
    <form class="form-horizontal" role="form" action="{{ route('blogs.update', $data->id) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-9">
                <div class="panel">
                    <div class="panel-heading">
                        <span class="panel-title">Blog Information</span>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Title</label>
                            <div class="col-lg-8">
                                <input type="text" id="title" name="title" class="form-control"
                                    value="{{ old('title', $data->title) }}" placeholder="Enter blog title" required>
                                <input type="hidden" id="uri" name="uri" value="{{ old('uri', $data->uri) }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Subtitle</label>
                            <div class="col-lg-8">
                                <input type="text" name="sub_title" class="form-control"
                                    value="{{ old('sub_title', $data->sub_title) }}" placeholder="Enter subtitle">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Associated Title</label>
                            <div class="col-lg-8">
                                <input type="text" name="associated_title" class="form-control"
                                    value="{{ old('associated_title', $data->associated_title) }}"
                                    placeholder="Enter associated title">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Brief</label>
                            <div class="col-lg-8">
                                <textarea name="brief" class="form-control" rows="4" placeholder="Short blog introduction">{{ old('brief', $data->brief) }}</textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Blog Writer</label>
                            <div class="col-lg-8">
                                <input type="text" name="blog_writer" class="form-control"
                                    value="{{ old('blog_writer', $data->blog_writer) }}" placeholder="Author name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Blog Type</label>
                            <div class="col-lg-8">
                                <select name="blog_type" class="form-control" required>
                                    <option value="">Select Blog Type</option>
                                    @foreach ($type as $row)
                                        <option value="{{ $row->id }}" {{ old('blog_type', $data->blog_type) == $row->id ? 'selected' : '' }}>
                                            {{ $row->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-3 control-label">Description</label>
                            <div class="col-lg-8">
                                <textarea name="description" class="form-control my-editor" rows="10">{{ old('description', $data->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    @include('admin.seo.seo-form', [
                        'seo' => $data->seo ?? null,
                    ])
                </div>
            </div>
            <div class="col-md-3">
                <div class="admin-form">
                    {{-- Publish Panel --}}
                    <div class="sid_bvijay mb10">
                        <div class="hd_show_con">
                            <div class="publice_edi">
                                Status:
                                <select name="status" class="form-control input-sm"
                                    style="display:inline-block;width:auto;margin-left:5px;">
                                    <option value="0" {{ old('status', $data->status) == 0 ? 'selected' : '' }}>Draft
                                    </option>
                                    <option value="1" {{ old('status', $data->status) == 1 ? 'selected' : '' }}>
                                        Published</option>
                                </select>
                            </div>
                        </div>
                        <footer>
                            <div id="publishing-action">
                                <input type="submit" class="btn btn-primary btn-lg" value="Update">
                            </div>
                            <div class="clearfix"></div>
                        </footer>
                    </div>
                    {{-- Blog Date --}}
                    <div class="sid_bvijay mb10">
                        <h4>Blog Date</h4>
                        <label class="field text">
                            <input type="date" name="blog_date" class="form-control"
                                value="{{ old('blog_date', $data->blog_date ? \Carbon\Carbon::parse($data->blog_date)->format('Y-m-d') : date('Y-m-d')) }}"
                                max="{{ date('Y-m-d') }}">
                        </label>
                    </div>
                    {{-- Blog Order --}}
                    <div class="sid_bvijay mb10">
                        <h4>Blog Order</h4>
                        <label class="field text">
                            <input type="number" min="1" name="blog_order" class="form-control"
                                placeholder="Blog Order" value="{{ old('blog_order', $data->blog_order) }}">
                        </label>
                    </div>
                    {{-- Banner Image --}}
                    <div class="sid_bvijay mb10">
                        <div class="hd_show_con">
                            <h4>Banner Image</h4>
                            @if ($data->banner)
                                <div class="blog-image-preview" id="banner-preview">
                                    <button type="button" class="delete-blog-image" data-type="banner"
                                        title="Delete Banner">
                                        &times;
                                    </button>
                                    <img src="{{ asset('uploads/blogs/' . $data->banner) }}" alt="Banner">
                                </div>
                            @endif
                            <input type="file" name="banner" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Recommended: Wide landscape image.</small>
                        </div>
                    </div>
                    {{-- Thumbnail Image --}}
                    <div class="sid_bvijay mb10">
                        <div class="hd_show_con">
                            <h4>Thumbnail Image</h4>
                            @if ($data->thumbnail)
                                <div class="blog-image-preview" id="thumbnail-preview">
                                    <button type="button" class="delete-blog-image" data-type="thumbnail"
                                        title="Delete Thumbnail">
                                        &times;
                                    </button>
                                    <img src="{{ asset('uploads/blogs/' . $data->thumbnail) }}" alt="Thumbnail">
                                </div>
                            @endif
                            <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Used for blog listing and cards.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection
@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#title').on('keyup change', function() {
                let title = $(this).val();
                let uri = title.toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                $('#uri').val(uri);
            });
        });
    </script>
    <script>
        $(document).on('click', '.delete-blog-image', function() {
            let button = $(this);
            let type = button.data('type');
            let preview = $('#' + type + '-preview');
            let id = "{{ $data->id }}";

            if (!confirm('Are you sure you want to delete this ' + type + '?')) {
                return;
            }

            $.ajax({
                type: 'DELETE',
                url: "{{ url('admin/blogs') }}/" + id + "/image/" + type,
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    button.prop('disabled', true).text('...');
                },
                success: function(response) {
                    if (response.success) {
                        preview.fadeOut(300, function() {
                            $(this).remove();
                        });
                    }
                },
                error: function(xhr) {
                    button.prop('disabled', false).html('&times;');
                    alert(xhr.responseJSON?.message || 'Unable to delete image.');
                }
            });
        });
    </script>
@endsection
