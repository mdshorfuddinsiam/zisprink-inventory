<x-backend.layouts.admin-master title="Customer Manage">

    @push('styles')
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
            <div class="ibox-head" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="ibox-title">Customer Manage</div>
                <a href="{{ route('admin.customers.create') }}" class="btn btn-info">Create New</a>
            </div>
            <div class="ibox-body">

                @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                <table class="table table-striped table-bordered table-hover" id="example-table" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($show_data as $supplier)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ asset($supplier->image) }}" width="80" alt="">
                            </td>
                            <td>{{ @$supplier->name }}</td>
                            <td>{{ @$supplier->phone }}</td>
                            <td>{{ @$supplier->email }}</td>
                            <td>{{ @$supplier->address }}</td>
                            <td>
                                @if($supplier->status == 1)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                        <i class="fa fa-cogs"></i> Actions <i class="fa fa-angle-down"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.customers.edit', $supplier->id) }}">Edit</a>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.customers.destroy', $supplier->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item" type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="8" class="text-center">No customers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('backend') }}/assets/vendors/DataTables/datatables.min.js"></script>
        <script>
            $(function() {
                $('#example-table').DataTable({
                    pageLength: 10
                });
            });
        </script>
    @endpush

</x-backend.layouts.admin-master>
