<x-backend.layouts.admin-master title="Category Manage">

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

    <div class="row">
        <div class="col-md-8">
            <div class="page-content fade-in-up">
                <div class="ibox">
                    <div class="ibox-head" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="ibox-title" style="margin: 0;">Category Create</div>
                        {{-- <a href="{{ route('admin.categories.create') }}" class="btn btn-info" style="margin-left: auto;">
                            Create New
                        </a> --}}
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
                                    <th>Branch</th>
                                    <th>Name</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($show_data as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ @$row->branch->name }}</td>
                                    <td>{{ $row->name }}</td>
                                    <td>
                                        <img src="{{ asset($row->image) }}" width="80" alt="{{ $row->name }}">
                                    </td>
                                    <td>{{ $row->status == 1? 'active' : 'inactive' }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-cogs"></i> Actions <i class="fa fa-angle-down"></i></button>
                                            <ul class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 33px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                {{-- <li>
                                                    <a class="dropdown-item" href="{{ route('admin.categories.edit', ['category' => $row->id]) }}">Edit</a>
                                                </li> --}}
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#exampleModal-{{ $row->id }}">Edit</a>
                                                </li>
                                                <li>
                                                    <form id="delete-form-{{ $row->id }}" action="{{ route('admin.categories.destroy', ['category' => $row->id]) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        
                                                        <button class="dropdown-item" type="button" onclick="confirmDelete({{ $row->id }})">Delete</button>
                                                        {{-- <button class="dropdown-item" type="submit">Delete</button> --}}
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>

                                {{-- _______ Start : Modal _______ --}}
                                <div class="modal fade" id="exampleModal-{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Category Edit</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <form method="POST" action="{{ route('admin.categories.update', ['category' => $row->id]) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                          <div class="modal-body">
                                              <div class="form-group">
                                                <label for="branch_id" class="col-form-label">Branch:</label>
                                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id">
                                                    @forelse($branches as $branch)
                                                    <option value="1" @selected(old('branch_id', $row->branch_id) == $branch->id)>{{ $branch->name }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                                @error('branch_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                              </div>
                                              <div class="form-group">
                                                <label for="name" class="col-form-label">Name:</label>
                                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $row->name) }}">
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                              </div>
                                              <div class="form-group">
                                                <label for="image" class="col-form-label">Image:</label>
                                                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" >
                                                @if($row->image)
                                                    <img src="{{ asset($row->image) }}" width="100" alt="{{ $row->name }}" class="mt-2">
                                                @endif
                                                @error('image')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                              </div>
                                              <div class="form-group">
                                                <label for="status" class="col-form-label">Status:</label>
                                                <select class="form-control @error('status') is-invalid @enderror" name="status">
                                                    <option value="1" @selected(old('status', $row->status) == 1)>Active</option>
                                                    <option value="0" @selected(old('status', $row->status) == 0)>Inactive</option>
                                                </select>
                                                @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                              </div>
                                              {{-- <div class="form-group">
                                                <label for="message-text" class="col-form-label">Message:</label>
                                                <textarea class="form-control" id="message-text"></textarea>
                                              </div> --}}
                                          </div>
                                          <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                          </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                                {{-- _______ End : Modal _______ --}}
                                @empty
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ibox">
                <div class="ibox-head">
                    <div class="ibox-title">Category Create</div>
                    <div class="ibox-tools">
                        <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                        <a class="fullscreen-link"><i class="fa fa-expand"></i></a>
                    </div>
                </div>
                <div class="ibox-body">
                    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Branch Field -->
                        <div class="form-group">
                            <label>Branch</label>
                            <select class="form-control @error('branch_id') is-invalid @enderror"  name="branch_id">
                                <option value="">Select Branch</option>
                                @forelse($branches as $branch)
                                <option value="1" @selected(old('branch_id') == $branch->id)>{{ $branch->name }}</option>
                                @empty
                                @endforelse
                            </select>
                            @error('branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Name Field -->
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control @error('name') is-invalid @enderror" 
                                   type="text" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   placeholder="Category Name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image Field -->
                        <div class="form-group">
                            <label>Image</label>
                            <input class="form-control @error('image') is-invalid @enderror" 
                                   type="file" 
                                   name="image">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status Field -->
                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                    name="status">
                                <option value="">Select Status</option>
                                <option value="1" @selected(old('status') == '1')>Active</option>
                                <option value="0" @selected(old('status') == '0')>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>

                    </form>
                </div>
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

