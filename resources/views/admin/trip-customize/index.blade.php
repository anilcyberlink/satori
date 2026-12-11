
@extends('admin.master')

@section('title', 'Trip Customize')

@section('breadcrumb')
@endsection

@section('content')
    <div class="tray tray-center" style="min-height: 647px;">
        <div class="panel">
            <div class="panel-heading">
                <span class="panel-title">Custom Trip Requests</span>
            </div>

            <div class="panel-body ph20">
                <div class="table-responsive mhn20 mvn15">
                    <table class="table admin-form table-striped dataTable" id="datatable3">
                        <thead>
                            <tr class="bg-light">
                                <th>SN</th>
                                <th>Traveler Details</th>
                                <th>Destination</th>
                                <th>Travelers</th>
                                <th>Inquiry On</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($customize as $key => $row)
                                <tr class="bg-light">
                                    <td>{{ $key + 1 }}</td>

                                    <td>
                                        <strong>{{ $row->full_name ?: '-' }}</strong><br>
                                        {{ $row->email ?: '-' }}<br>
                                        {{ $row->phone ?: '-' }}<br>
                                        {{ $row->country ?: '-' }}
                                    </td>

                                    <td>{{ $row->destination ?: '-' }}</td>


                                    <td>
                                        <strong>{{ $row->traveler_count ?? '-' }}</strong>
                                        @if($row->travel_party)
                                            <br>{{ $row->travel_party }}
                                        @endif
                                    </td>

                                    <td>
                                        {{ $row->created_at ? $row->created_at->format('d M Y') : '-' }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.trip-customize.show', $row->id) }}">View</a>
                                        |
                                        <form action="{{ route('trip-customize.destroy', $row->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this request?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="border: none; background: none; padding: 0; color: #dc3545; cursor: pointer;">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete this request?");
        }
    </script>
@endsection

@section('libraries')
    <script src="{{ asset('vendor/plugins/datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('vendor/plugins/datatables/extensions/TableTools/js/dataTables.tableTools.min.js') }}"></script>
    <script src="{{ asset('vendor/plugins/datatables/extensions/ColReorder/js/dataTables.colReorder.min.js') }}"></script>
    <script src="{{ asset('vendor/plugins/datatables/media/js/dataTables.bootstrap.js') }}"></script>

    <script>
        $('#datatable3').dataTable({
            "aoColumnDefs": [{
                'bSortable': false,
                'aTargets': [-1]
            }],
            "iDisplayLength": 20,
            "aLengthMenu": [
                [5, 10, 25, 50, -1],
                [5, 10, 25, 50, "All"]
            ],
            "sDom": '<"dt-panelmenu clearfix"Tfr>t<"dt-panelfooter clearfix"ip>',
            "oTableTools": {
                "sSwfPath": "{{ asset('vendor/plugins/datatables/extensions/TableTools/swf/copy_csv_xls_pdf.swf') }}"
            }
        });
    </script>
@endsection
