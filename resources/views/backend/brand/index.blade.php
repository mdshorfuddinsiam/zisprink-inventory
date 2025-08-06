<x-backend.layouts.admin-master title="Brand Manage">

    @push('styles')
    <!-- PLUGINS STYLES-->
    <link href="{{ asset('backend') }}/assets/vendors/DataTables/datatables.min.css" rel="stylesheet" />
    <style>
        .dropdown-menu>li>a {
            width: 80% !important;
        }
        .dropdown-item {
            width: 80% !important;
        }
    </style>
    @endpush

    <div class="page-content fade-in-up">
        <div class="ibox">
            {{-- <div class="ibox-head">
                <div class="ibox-title">Brand Create</div>
            </div> --}}
            <div class="ibox-head" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="ibox-title" style="margin: 0;">Brand Create</div>
                <a href="{{ route('admin.brands.create') }}" class="btn btn-info" style="margin-left: auto;">
                    Create New
                </a>
            </div>
            <div class="ibox-body">

                @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif

                <table class="table table-striped table-bordered table-hover" id="example-table" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Name</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    {{-- <tfoot>
                        <tr>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Office</th>
                            <th>Age</th>
                            <th>Start date</th>
                            <th>Salary</th>
                        </tr>
                    </tfoot> --}}
                    <tbody>
                        @forelse($show_data as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->name }}</td>
                            <td>
                                <img src="{{ asset($row->image) }}" width="80" alt="{{ $row->name }}">
                            </td>
                            <td>{{ $row->status == 1? 'active' : 'inactive' }}</td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-cogs"></i> Actions <i class="fa fa-angle-down"></i></button>
                                    <ul class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 33px, 0px); top: 0px; left: 0px; will-change: transform;">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.brands.edit', ['brand' => $row->id]) }}">Edit</a>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.brands.destroy', ['brand' => $row->id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item" type="submit" >Delete</button>
                                            </form>
                                        </li>
                                        {{-- <li>
                                            <a class="dropdown-item" href="javascript:;">Dropdown link</a>
                                        </li> --}}
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <!-- PAGE LEVEL PLUGINS-->
        <script src="{{ asset('backend') }}/assets/vendors/DataTables/datatables.min.js" type="text/javascript"></script>
        <!-- PAGE LEVEL SCRIPTS-->
        <script type="text/javascript">
            $(function() {
                $('#example-table').DataTable({
                    pageLength: 10,
                    //"ajax": './assets/demo/data/table_data.json',
                    /*"columns": [
                        { "data": "name" },
                        { "data": "office" },
                        { "data": "extn" },
                        { "data": "start_date" },
                        { "data": "salary" }
                    ]*/
                });
            })
        </script>
    @endpush

</x-backend.layouts.admin-master>

