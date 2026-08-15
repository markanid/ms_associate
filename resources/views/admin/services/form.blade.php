@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf @if($service->exists) @method('PUT') @endif
        <div class="card-body">
            <div class="row">
                <div class="col-md-9">
                    <div class="form-group">
                        <label for="name">Service name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" class="form-control @error('name') is-invalid @enderror" maxlength="255" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-center">
                    <div class="custom-control custom-checkbox mt-3">
                        <input type="checkbox" class="custom-control-input" id="featured" name="featured" value="1" {{ old('featured', $service->featured) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="featured">Featured service</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="description">Description <span class="text-danger">*</span></label>
                <textarea id="description" name="description" rows="7" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $service->description) }}</textarea>
                @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="keyword">Keywords</label>
                <textarea id="keyword" name="keyword" rows="2" class="form-control @error('keyword') is-invalid @enderror" placeholder="Comma-separated search terms">{{ old('keyword', $service->keyword) }}</textarea>
                @error('keyword')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="row">
                <div class="col-md-7">
                    <div class="form-group">
                        <label for="image">Service image {{ $service->exists ? '' : '*' }}</label>
                        <div class="custom-file">
                            <input type="file" id="image" name="image" class="custom-file-input" accept="image/jpeg,image/png,image/webp,image/avif" data-image-input="#service-preview" {{ $service->exists ? '' : 'required' }}>
                            <label class="custom-file-label" for="image">Choose image</label>
                        </div>
                        @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="image_alt_tag">Image alternative text <span class="text-danger">*</span></label>
                        <input type="text" id="image_alt_tag" name="image_alt_tag" value="{{ old('image_alt_tag', $service->image_alt_tag) }}" class="form-control @error('image_alt_tag') is-invalid @enderror" maxlength="500" required>
                        @error('image_alt_tag')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-5 text-center">
                    <img id="service-preview" src="{{ $service->image ? asset('storage/services/'.$service->image) : '' }}" alt="Service preview" class="img-thumbnail {{ $service->image ? '' : 'd-none' }}" style="max-width:260px;max-height:180px;object-fit:cover">
                </div>
            </div>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save service</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#description').summernote({
            height: 240,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['codeview']]
            ]
        });
    });
</script>
@endpush
