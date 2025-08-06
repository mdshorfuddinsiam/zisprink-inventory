<x-backend.layouts.admin-master title="Brand Create">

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
                <form action="{{ route('admin.brands.update', ['brand' => $edit_data->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Name</label>
                        <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $edit_data->name) }}" placeholder="Brand Name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Image</label>
                        <input class="form-control @error('image') is-invalid @enderror" type="file" name="image">
                        @if($edit_data->image)
                            <img src="{{ asset($edit_data->image) }}" width="100" alt="{{ $edit_data->name }}" class="mt-2">
                        @endif
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" name="status">
                            <option value="1" @selected(old('status', $edit_data->status) == 1)>Active</option>
                            <option value="0" @selected(old('status', $edit_data->status) == 0)>Inactive</option>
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

</x-backend.layouts.admin-master>