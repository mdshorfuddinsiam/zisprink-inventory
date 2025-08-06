<x-backend.layouts.admin-master title="Product Create">
    @push('styles')
    <link href="{{ asset('backend') }}/assets/vendors/summernote/dist/summernote.css" rel="stylesheet" />
    @endpush

    <div class="row">
        <div class="col-md-12">
            <div class="ibox">
                <div class="ibox-head d-flex justify-content-between align-items-center">
                    <div class="ibox-title">Create Product</div>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-dark">Back to List</a>
                </div>

                <div class="ibox-body">
                    @if(session('message'))
                        <div class="alert alert-success">{{ session('message') }}</div>
                    @endif

                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Name -->
                        <div class="form-group">
                            <label for="name">Product Name <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                value="{{ old('name') }}" 
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter product name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="form-group">
                            <label for="category_id">Category <span class="text-danger">*</span></label>
                            <select 
                                name="category_id" 
                                id="category_id" 
                                class="form-control @error('category_id') is-invalid @enderror">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sub Category -->
                        <div class="form-group">
                            <label for="sub_category_id">Sub-Category </label>
                            <select 
                                name="sub_category_id" 
                                id="sub_category_id" 
                                class="form-control @error('sub_category_id') is-invalid @enderror">
                                <option value="">Select Sub-Category</option>
                            </select>
                            @error('sub_category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Child Category -->
                        <div class="form-group">
                            <label for="child_category_id">Child-Category </label>
                            <select 
                                name="child_category_id" 
                                id="child_category_id" 
                                class="form-control @error('child_category_id') is-invalid @enderror">
                                <option value="">Select Child-Category</option>
                            </select>
                            @error('child_category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Brand -->
                        <div class="form-group">
                            <label for="brand_id">Brand</label>
                            <select 
                                name="brand_id" 
                                id="brand_id" 
                                class="form-control @error('brand_id') is-invalid @enderror">
                                <option value="">Select Brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}" @selected(old('brand_id') == $brand->id)>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div class="form-group">
                            <label for="price">Price <span class="text-danger">*</span></label>
                            <input 
                                type="number" 
                                name="price" 
                                id="price" 
                                value="{{ old('price') }}" 
                                class="form-control @error('price') is-invalid @enderror"
                                min="0" placeholder="Enter price">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Discount Price -->
                        {{-- <div class="form-group">
                            <label for="discount_price">Discount Price</label>
                            <input 
                                type="number" 
                                name="discount_price" 
                                id="discount_price" 
                                value="{{ old('discount_price') }}" 
                                class="form-control @error('discount_price') is-invalid @enderror"
                                step="0.01" placeholder="Optional">
                            @error('discount_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}

                        <!-- Old Price -->
                        <div class="form-group">
                            <label for="old_price">Old Price</label>
                            <input 
                                type="number" 
                                name="old_price" 
                                id="old_price" 
                                value="{{ old('old_price') }}" 
                                class="form-control @error('old_price') is-invalid @enderror"
                                min="0" placeholder="Optional">
                            @error('old_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stock -->
                        <div class="form-group">
                            <label for="stock">Stock Quantity <span class="text-danger">*</span></label>
                            <input 
                                type="number" 
                                name="stock" 
                                id="stock" 
                                value="{{ old('stock') }}" 
                                class="form-control @error('stock') is-invalid @enderror"
                                placeholder="Enter stock quantity">
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="short_description">Short Description <span class="text-danger">*</span></label>
                            <textarea 
                                name="short_description" 
                                id="short_description" 
                                rows="5"
                                class="form-control @error('short_description') is-invalid @enderror"
                                placeholder="Write short description">{{ old('short_description') }}</textarea>
                            @error('short_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="long_description">Long Description <span class="text-danger">*</span></label>
                            <textarea 
                                name="long_description" 
                                id="summernote" data-plugin="summernote" data-air-mode="true" 
                                rows="5"
                                class="form-control @error('long_description') is-invalid @enderror"
                                placeholder="Write short long description">{{ old('long_description') }}</textarea>
                            @error('long_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image -->
                        <div class="form-group">
                            <label for="image">Product Thumbnail <span class="text-danger">*</span></label>
                            <input 
                                type="file" 
                                name="image" 
                                id="image" 
                                class="form-control-file @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select 
                                name="status" 
                                id="status" 
                                class="form-control @error('status') is-invalid @enderror">
                                <option value="">Select Status</option>
                                <option value="1" @selected(old('status') == '1')>Active</option>
                                <option value="0" @selected(old('status') == '0')>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Save Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('backend') }}/assets/vendors/summernote/dist/summernote.min.js" type="text/javascript"></script>
        <!-- PAGE LEVEL SCRIPTS-->
        <script type="text/javascript">
            $(function() {
                $('#summernote').summernote();
                $('#summernote_air').summernote({
                    airMode: true
                });
            });
        </script>
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).ready(function(){
                $('#category_id').on('change', function(){
                    let category_id = $(this).val();
                    // alert(category_id);

                    if(category_id){
                        $.ajax({
                            url:"{{ url('admin/get-subcategories') }}/" + category_id,
                            method:"GET",
                            dataType:"json",
                            success:function(response){
                                console.log(response.data);
                                $('#sub_category_id').empty();
                                $('#child_category_id').empty();
                                $('#sub_category_id').append(`<option value="">Select Sub-Category</option>`);
                                $.each(response.data, function(index, value){
                                    $('#sub_category_id').append(`<option value="${value.id}">${value.name}</option>`);
                                });
                            },
                        });
                    }else{
                        alert('Category Id not found!!');
                        $('#sub_category_id').empty();
                    }
                });
            });
        
            $(document).ready(function(){
                $('#sub_category_id').on('change', function(){
                    let sub_category_id = $(this).val();
                    // alert(sub_category_id);

                    if(sub_category_id){
                        $.ajax({
                            url:"{{ url('admin/get-childcategories') }}",
                            method:"POST",
                            dataType:"json",
                            data:{sub_category_id:sub_category_id},
                            success:function(response){
                                console.log(response.data);
                                $('#child_category_id').empty();
                                $('#child_category_id').append(`<option value="">Select Child-Category</option>`);
                                $.each(response.data, function(index, value){
                                    $('#child_category_id').append(`<option value="${value.id}">${value.name}</option>`);
                                });
                            },
                        });
                    }else{
                        alert('Category Id not found!!');
                        $('#child_category_id').empty();
                    }
                });
            });
        </script>
    @endpush
</x-backend.layouts.admin-master>
