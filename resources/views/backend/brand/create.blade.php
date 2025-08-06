<x-backend.layouts.admin-master title="Brand Create">

{{-- <div class="page-heading">
    <h1 class="page-title">Brand Create</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="index.html"><i class="la la-home font-20"></i></a>
        </li>
        <li class="breadcrumb-item">Basic Form</li>
    </ol>
</div> --}}

<div class="row">
    <div class="col-md-12">
        <div class="ibox">
            <div class="ibox-head">
                <div class="ibox-title">Brand Create</div>
                <div class="ibox-tools">
                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                    <a class="fullscreen-link"><i class="fa fa-expand"></i></a>
                </div>
            </div>
            <div class="ibox-body">
                <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
                	@csrf

                	<!-- Name Field -->
                    <div class="form-group">
                        <label>Name</label>
                        <input class="form-control @error('name') is-invalid @enderror" 
                               type="text" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="Brand Name">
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

                    {{-- <div class="form-group">
                        <label>Default input</label>
                        <input class="form-control" type="text" placeholder="Default input">
                    </div>
                    
                    <div class="form-group">
                        <label>Select</label>
                        <select class="form-control">
                            <option value="">option 1</option>
                            <option value="">option 2</option>
                            <option value="">option 3</option>
                        </select>
                    </div> --}}
                    {{-- <div class="form-group">
                        <label>textarea</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div> --}}
                    {{-- <div class="form-group">
                        <label>Checkboxes & Radios</label>
                        <div class="row">
                            <div class="col-6 m-b-20">
                                <div class="check-list">
                                    <label class="ui-checkbox">
                                        <input type="checkbox">
                                        <span class="input-span"></span>Checkbox</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 m-b-20">
                                <div class="check-list">
                                    <label class="ui-radio">
                                        <input type="radio" name="test">
                                        <span class="input-span"></span>Radio</label>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    {{-- <div class="form-group">
                        <label>Inline Checkboxes</label>
                        <div class="m-b-10">
                            <label class="ui-checkbox ui-checkbox-inline">
                                <input type="checkbox">
                                <span class="input-span"></span>Option 1</label>
                            <label class="ui-checkbox ui-checkbox-inline">
                                <input type="checkbox">
                                <span class="input-span"></span>Option 2</label>
                            <label class="ui-checkbox ui-checkbox-inline">
                                <input type="checkbox">
                                <span class="input-span"></span>Option 3</label>
                        </div>
                        <div>
                            <label class="ui-radio ui-radio-inline">
                                <input type="radio" name="test">
                                <span class="input-span"></span>Option 1</label>
                            <label class="ui-radio ui-radio-inline">
                                <input type="radio" name="test">
                                <span class="input-span"></span>Option 2</label>
                            <label class="ui-radio ui-radio-inline">
                                <input type="radio" name="test">
                                <span class="input-span"></span>Option 3</label>
                        </div>
                    </div> --}}

                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Submit</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

</x-backend.layouts.admin-master>