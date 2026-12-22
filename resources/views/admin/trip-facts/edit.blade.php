@extends('admin.master')
@section('title', 'Trip Fact')
@section('breadcrumb')
    <a href="{{ url('admin/trip-facts') }}" class="btn btn-primary btn-sm">List</a>
@endsection
@section('content')
    <form class="form-horizontal" role="form" action="{{ url('admin/trip-facts/' . $tripFact->id) }}" method="post"
        enctype="multipart/form-data">
        {{ csrf_field() }}
        {{ method_field('PUT') }}
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-heading">
                    <span class="panel-title">Edit Trip Fact</span>
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <label for="title" class="col-lg-2 control-label">Title</label>
                        <div class="col-lg-6">
                            <div class="bs-component">
                                <input type="text" id="title" name="title" class="form-control"
                                    value="{{ $tripFact->title }}" placeholder="" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-2 control-label" for="banner">Icon Class</label>
                        <div class="col-lg-6">
                            <div class="bs-component">
                                <input type="text" class="form-control" name="class" value="{{ $tripFact->class }}" />
                            </div>
                            <div class="text-muted">
                                Enter only the icon class names (e.g. <code>fa-sharp fa-solid fa-camera</code>). Do not include the <code>&lt;i&gt;</code> HTML tag.
                                (Visit <a href="https://fontawesome.com/search?s=solid" target="_blank">Font Awesome</a> for reference.)
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-2 control-label" for="picture">Icon</label>
                        <div class="col-lg-6">
                            <div class="bs-component">
                                <input type="file" id="picture" class="form-control" name="picture" />
                                @if ($tripFact->icon)
                                    <div class="mt-2">
                                        <img src="{{ asset('uploads/icons/' . $tripFact->icon) }}" alt="Trip Fact Icon"
                                            width="60">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-lg-2 control-label">Status</label>
                        <div class="col-lg-6">
                            <div class="bs-component">
                                <label class="checkbox-inline">
                                    <input type="checkbox" name="status" value="1"
                                        {{ $tripFact->status == 1 ? 'checked' : '' }}>
                                    Active
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-lg-2 control-label"></label>
                        <div class="col-lg-6">
                            <div class="bs-component">
                                <input type="submit" class="form-control btn btn-primary" name="submit" value="Update" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
