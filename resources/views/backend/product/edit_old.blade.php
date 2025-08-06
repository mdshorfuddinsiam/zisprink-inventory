<x-backend.layouts.admin-master title="Product Edit">
@push('styles')
<link href="{{ asset('backend') }}/assets/vendors/summernote/dist/summernote.css" rel="stylesheet" />
@endpush

<div class="row">
    <div class="col-md-12">
        <div class="ibox">
            <div class="ibox-head">
                <div class="ibox-title">Product Edit</div>
                <div class="ibox-tools">
                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                    <a class="fullscreen-link"><i class="fa fa-expand"></i></a>
                </div>
            </div>
            <div class="ibox-body">
                <form action="{{ route('admin.products.update', $edit_data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Product Name <span class="text-danger">*</span></label>
                        <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $edit_data->name) }}" placeholder="Enter product name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Category <span class="text-danger">*</span></label>
                        <select class="form-control @error('category_id') is-invalid @enderror" name="category_id" id="category_id">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $edit_data->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Sub-Category</label>
                        <select class="form-control @error('sub_category_id') is-invalid @enderror" name="sub_category_id" id="sub_category_id">
                            <option value="">Select Sub-Category</option>
                            @foreach($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}" @selected(old('sub_category_id', $edit_data->sub_category_id) == $subcategory->id)>
                                    {{ $subcategory->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sub_category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Child-Category</label>
                        <select class="form-control @error('child_category_id') is-invalid @enderror" name="child_category_id" id="child_category_id">
                            <option value="">Select Child-Category</option>
                            @foreach($childcategories as $childcategory)
                                <option value="{{ $childcategory->id }}" @selected(old('child_category_id', $edit_data->child_category_id) == $childcategory->id)>
                                    {{ $childcategory->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('child_category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Brand</label>
                        <select class="form-control @error('brand_id') is-invalid @enderror" name="brand_id">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" @selected(old('brand_id', $edit_data->brand_id) == $brand->id)>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Price <span class="text-danger">*</span></label>
                        <input class="form-control @error('price') is-invalid @enderror" type="number" min="0" name="price" value="{{ old('price', $edit_data->price) }}" placeholder="Enter price">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- <div class="form-group">
                        <label>Discount Price</label>
                        <input class="form-control @error('discount_price') is-invalid @enderror" type="number" step="0.01" name="discount_price" value="{{ old('discount_price', $edit_data->discount_price) }}" placeholder="Enter discount price">
                        @error('discount_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div> --}}

                    <div class="form-group">
                        <label>Old Price</label>
                        <input class="form-control @error('old_price') is-invalid @enderror" type="number" min="0" name="old_price" value="{{ old('old_price', $edit_data->old_price) }}" placeholder="Enter old price">
                        @error('old_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Stock <span class="text-danger">*</span></label>
                        <input class="form-control @error('stock') is-invalid @enderror" type="number" name="stock" value="{{ old('stock', $edit_data->stock) }}" placeholder="Stock Quantity">
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="short_description">Short Description <span class="text-danger">*</span></label>
                        <textarea 
                            name="short_description" 
                            id="short_description" 
                            rows="5"
                            class="form-control @error('short_description') is-invalid @enderror"
                            placeholder="Write short description">{{ old('short_description', $edit_data->short_description) }}</textarea>
                        @error('short_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="long_description">Long Description <span class="text-danger">*</span></label>
                        <textarea 
                            name="long_description" 
                            id="summernote" 
                            rows="5"
                            class="form-control @error('long_description') is-invalid @enderror"
                            placeholder="Write short description">{!! old('long_description', $edit_data->long_description) !!}</textarea>
                        @error('long_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Image <span class="text-danger">*</span></label>
                        <input class="form-control @error('image') is-invalid @enderror" type="file" name="image">
                        @if($edit_data->image)
                            <img src="{{ asset($edit_data->image) }}" width="100" class="mt-2" alt="{{ $edit_data->name }}">
                        @endif
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Status <span class="text-danger">*</span></label>
                        <select class="form-control @error('status') is-invalid @enderror" name="status">
                            <option value="1" @selected(old('status', $edit_data->status) == 1)>Active</option>
                            <option value="0" @selected(old('status', $edit_data->status) == 0)>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Update Product</button>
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
            $('.category_id').on('change', function(){
                let category_id = $(this).val();
                // alert(category_id);

                if(category_id){
                    $.ajax({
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
