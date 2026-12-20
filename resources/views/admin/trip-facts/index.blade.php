
@extends('admin.master')
@section('title', 'Trip Facts')
@section('breadcrumb')
    <a href="{{ url('admin/trip-facts/create') }}" class="btn btn-primary btn-sm">Create</a>
@endsection
@section('content')
    <section class="table-layout animated fadeIn">
        <div class="">
            <div class="panel">
                <div class="panel-heading">
                    <span class="panel-title">Trip Facts</span>
                </div>
                <div class="panel-body ph20">
                    <div class="tab-content">
                        <div id="users" class="tab-pane active">
                            <div class="table-responsive mhn20 mvn15">
                                <table class="table admin-form theme-warning fs13">
                                    <thead>
                                        <tr class="bg-light">
                                            <th>SN</th>
                                            <th>Title</th>
                                            <th>Icon Class</th>
                                            <th>Icon</th>
                                            <th>Status</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($data) > 0)
                                            @foreach($data as $row)
                                                <tr class="id{{ $row->id }}">
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ ucfirst($row->title) }}</td>
                                                    <td>{{ $row->class }}</td>
                                                    <td>
                                                        @if($row->icon)
                                                            <img src="{{ asset('uploads/icons/' . $row->icon) }}" width="50" alt="{{ $row->title }}">
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($row->status == 1)
                                                            <span class="label label-success">Active</span>
                                                        @else
                                                            <span class="label label-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ url('admin/trip-facts/' . $row->id . '/edit') }}">Edit</a> |
                                                        <span class="trash">
                                                            <a href="#{{ $row->id }}" class="btn-delete">Delete</a>
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6" class="text-center">No trip facts found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script type="text/javascript">
        jQuery(document).ready(function () {
            $('.btn-delete').on('click', function (e) {
                e.preventDefault();
                if (!confirm('Are you sure you want to delete this trip fact?')) return false;
                var csrf = $('meta[name="csrf-token"]').attr('content');
                var id = $(this).attr('href').slice(1);
                $.ajax({
                    type: 'DELETE',
                    url: "{{ url('admin/trip-facts') . '/' }}" + id,
                    data: { _token: csrf },
                    success: function (response) {
                        $('tbody tr.id' + id).remove();
                    },
                    error: function (xhr) {
                        alert('Error occurred while deleting!');
                    }
                });
            });
        });
    </script>
@endsection
