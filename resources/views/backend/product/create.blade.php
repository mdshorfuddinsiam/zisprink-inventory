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

                        <!-- Purchase Price -->
                        <div class="form-group">
                            <label for="purchase_price">Purchase Price <span class="text-danger">*</span></label>
                            <input 
                                type="number" 
                                name="purchase_price" 
                                id="purchase_price" 
                                value="{{ old('purchase_price') }}" 
                                class="form-control @error('purchase_price') is-invalid @enderror"
                                min="0" placeholder="Enter Purchase Price">
                            @error('purchase_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Selling Price -->
                        <div class="form-group">
                            <label for="selling_price">Selling Price</label>
                            <input 
                                type="number" 
                                name="selling_price" 
                                id="selling_price" 
                                value="{{ old('selling_price') }}" 
                                class="form-control @error('selling_price') is-invalid @enderror"
                                min="0" placeholder="Selling Price">
                            @error('selling_price')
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

                        <!-- Unit -->
                        <div class="form-group">
                            <label for="status">Unit <span class="text-danger">*</span></label>
                            <select 
                                name="unit" 
                                id="unit" 
                                class="form-control @error('unit') is-invalid @enderror">
                                <option value="">Select Unit</option>
                                <option value="pcs" @selected(old('unit') == 'pcs')>PCS</option>
                                <option value="kg" @selected(old('unit') == 'kg')>KG</option>
                                <option value="box" @selected(old('unit') == 'box')>Box</option>
                            </select>
                            @error('unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea 
                                name="description" 
                                id="description" 
                                rows="5"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Write short description">{{ old('description') }}</textarea>
                            @error('description')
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
    @endpush
</x-backend.layouts.admin-master>
