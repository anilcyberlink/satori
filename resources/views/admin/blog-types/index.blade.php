@extends('admin.master')
@section('title', 'Blog Types')

@section('content')
    <section class="animated fadeIn" style="padding: 20px 0;">

        <div class="row">
            <div class="col-xs-12">

                {{-- CREATE BLOG TYPE --}}
                <div class="well" style="background:#fff; border:1px solid #ddd; border-radius:4px; padding:20px; margin-bottom:20px;">

                    <div style="font-size:16px; font-weight:600; color:#333; margin-bottom:18px;">
                        <i class="fa fa-plus-circle" style="color:#0099a8;"></i>
                        Add New Blog Type
                    </div>

                    <form action="{{ url('admin/blog-types') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-sm-9">
                                <div class="form-group" style="margin-bottom:0;">
                                    <label for="title">Blog Type</label>
                                    <input type="text" name="title" id="title"
                                        class="form-control"
                                        value="{{ old('title') }}"
                                        placeholder="Enter blog type name"
                                        required>

                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-3">
                                <div class="form-group" style="margin-bottom:0;">
                                    <label style="display:block;">&nbsp;</label>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-plus"></i> Add Blog Type
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- BLOG TYPE LIST --}}
                <div style="background:#fff; border:1px solid #ddd; border-radius:4px;">

                    <div style="padding:15px 20px; border-bottom:1px solid #ddd; display:flex; align-items:center; justify-content:space-between;">
                        <span style="font-size:16px; font-weight:600; color:#333;">
                            Manage Blog Types
                        </span>

                        <span class="label label-info" style="font-size:12px;">
                            Total: {{ $data->count() }}
                        </span>
                    </div>

                    <div style="padding:15px;">
                        <div class="table-responsive">

                            <table class="table admin-form table-striped dataTable"
                                id="datatable3" style="width:100%;">

                                <thead>
                                    <tr class="bg-light">
                                        <th class="text-center" style="width:8%;">SN</th>
                                        <th>Blog Type</th>
                                        <th class="text-center" style="width:22%;">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($data as $row)
                                        <tr>
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>

                                            <td>
                                                {{-- DISPLAY --}}
                                                <div id="display-{{ $row->id }}">
                                                    <strong>{{ $row->title }}</strong>
                                                </div>

                                                {{-- EDIT --}}
                                                <form id="edit-{{ $row->id }}"
                                                    action="{{ url('admin/blog-types', $row->id) }}"
                                                    method="POST"
                                                    style="display:none; max-width:550px;">

                                                    @csrf
                                                    @method('PUT')

                                                    <div style="display:flex; align-items:center; gap:8px;">
                                                        <input type="text" name="title"
                                                            class="form-control"
                                                            value="{{ $row->title }}"
                                                            required>

                                                        <button type="submit"
                                                            class="btn btn-success btn-sm">
                                                            <i class="fa fa-check"></i> Save
                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-default btn-sm"
                                                            onclick="cancelEdit({{ $row->id }})">
                                                            Cancel
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>

                                            <td class="text-center">
                                                <div id="actions-{{ $row->id }}"
                                                    style="white-space:nowrap;">

                                                    <button type="button"
                                                        class="btn btn-primary btn-sm"
                                                        onclick="editBlogType({{ $row->id }})">
                                                        <i class="fa fa-pencil"></i> Edit
                                                    </button>

                                                    @if ($row->blogs_count > 0)
                                                        <button type="button" class="btn btn-default btn-sm"
                                                            disabled title="This blog type is currently assigned to blogs">
                                                            <i class="fa fa-lock"></i> In Use
                                                        </button>
                                                    @else
                                                        <form action="{{ url('admin/blog-types', $row->id) }}"
                                                            method="POST" style="display:inline;"
                                                            onsubmit="return confirm('Are you sure you want to delete this blog type?');">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="fa fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    @endif

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>
@endsection

@section('libraries')

    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/extensions/TableTools/js/dataTables.tableTools.min.js') }}"></script>
    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/extensions/ColReorder/js/dataTables.colReorder.min.js') }}"></script>
    <script src="{{ asset(env('PUBLIC_PATH') . 'vendor/plugins/datatables/media/js/dataTables.bootstrap.js') }}"></script>

    <script type="text/javascript">

        function editBlogType(id) {
            $('#display-' + id).hide();
            $('#actions-' + id).hide();
            $('#edit-' + id).show();
            $('#edit-' + id + ' input[name="title"]').focus();
        }

        function cancelEdit(id) {
            $('#edit-' + id).hide();
            $('#display-' + id).show();
            $('#actions-' + id).show();
        }

        $('document').ready(function() {
            $('#datatable3').dataTable({
                "bAutoWidth": false,
                "iDisplayLength": 10,
                "aLengthMenu": [
                    [5, 10, 25, 50, -1],
                    [5, 10, 25, 50, "All"]
                ],
                "oLanguage": {
                    "oPaginate": {
                        "sPrevious": "Previous",
                        "sNext": "Next"
                    }
                },
                "sDom": '<"dt-panelmenu clearfix"Tfr>t<"dt-panelfooter clearfix"ip>',
                "oTableTools": {
                    "sSwfPath": "{{ asset(env('PUBLIC_PATH')) }}vendor/plugins/datatables/extensions/TableTools/swf/copy_csv_xls_pdf.swf"
                }
            });
        });

    </script>
@endsection
