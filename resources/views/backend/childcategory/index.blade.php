<x-backend.layouts.admin-master title="Child-Category Manage">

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
                        <div class="ibox-title" style="margin: 0;">Child-Category Create</div>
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
                                    <th>Sub-Category</th>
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
                                    <td>{{ $row->subcategory->name }}</td>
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
                                                    <a class="dropdown-item" href="{{ route('admin.childcategories.edit', ['childcategory' => $row->id]) }}">Edit</a>
                                                </li> --}}
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#exampleModal-{{ $row->id }}">Edit</a>
                                                </li>
                                                <li>
                                                    <form id="delete-form-{{ $row->id }}" action="{{ route('admin.childcategories.destroy', ['childcategory' => $row->id]) }}" method="POST">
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
                                        <h5 class="modal-title" id="exampleModalLabel">Child-Category Edit</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <form method="POST" action="{{ route('admin.childcategories.update', ['childcategory' => $row->id]) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                          <div class="modal-body">
                                              <div class="form-group">
                                                <label for="category_id" class="col-form-label">Category:</label>
                                                <select class="form-control @error('category_id') is-invalid @enderror category_id" name="category_id">
                                                    @forelse($categories as $category)
                                                    <option value="{{ $category->id }}" @selected(old('category_id', $category->id) == $row->category_id)>{{ $category->name }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                                @error('category_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                              </div>
                                              <div class="form-group">
                                                <label for="sub_category_id" class="col-form-label">Sub-Category</label>
                                                <select class="form-control @error('sub_category_id') is-invalid @enderror sub_category_id" name="sub_category_id">
                                                    @forelse($subcategories as $subcategory)
                                                    <option value="{{ $subcategory->id }}" @selected(old('sub_category_id', $subcategory->id) == $row->sub_category_id)>{{ $subcategory->name }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                                @error('sub_category_id')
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
                    <div class="ibox-title">Child-Category Create</div>
                    <div class="ibox-tools">
                        <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                        <a class="fullscreen-link"><i class="fa fa-expand"></i></a>
                    </div>
                </div>
                <div class="ibox-body">
                    <form action="{{ route('admin.childcategories.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label  for="category_id" class="col-form-label">Category:</label>
                            <select class="form-control @error('category_id') is-invalid @enderror category_id" name="category_id" id="category_id">
                                @forelse($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @empty
                                @endforelse
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="sub_category_id" class="col-form-label">Sub-Category</label>
                            <select class="form-control @error('sub_category_id') is-invalid @enderror sub_category_id" name="sub_category_id" id="sub_category_id">
                                @forelse($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}" @selected(old('sub_category_id') == $subcategory->id)>{{ $subcategory->name }}</option>
                                @empty
                                @endforelse
                            </select>
                            @error('sub_category_id')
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
                                   placeholder="Child-Category Name">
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
    <script>
        {{-- Get Method --}}
        // $(document).ready(function(){
        //     $('.category_id').on('change', function(){
        //         let category_id = $(this).val();
        //         // alert(category_id);

        //         if(category_id){
        //             $.ajax({
        //                 url:"{{ url('admin/get-subcategories') }}/" + category_id,
        //                 method:"GET",
        //                 dataType:"json",
        //                 success:function(response){
        //                     console.log(response.data);
        //                     $('.sub_category_id').empty();
        //                     $('.sub_category_id').append(`<option value="">Select Sub-Category</option>`);
        //                     $.each(response.data, function(index, value){
        //                         $('.sub_category_id').append(`<option value="${value.id}">${value.name}</option>`);
        //                     });
        //                 },
        //             });
        //         }else{
        //             alert('Category Id not found!!');
        //             $('.sub_category_id').empty();
        //         }
        //     });
        // });

        // ------- POST method ----------
        // $.ajaxSetup({
        //     headers: {
        //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //     }
        // });
        
        $(document).ready(function(){
            $('.category_id').on('change', function(){
                let category_id = $(this).val();
                // alert(category_id);

                if(category_id){
                    $.ajax({
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        url:"{{ url('admin/get-subcategories') }}/" + category_id,
                        method:"GET",
                        dataType:"json",
                        success:function(response){
                            console.log(response.data);
                            $('.sub_category_id').empty();
                            $('.sub_category_id').append(`<option value="">Select Sub-Category</option>`);
                            $.each(response.data, function(index, value){
                                $('.sub_category_id').append(`<option value="${value.id}">${value.name}</option>`);
                            });
                        },
                    });
                }else{
                    alert('Category Id not found!!');
                    $('.sub_category_id').empty();
                }
            });
        });
    </script>
@endpush

</x-backend.layouts.admin-master>

