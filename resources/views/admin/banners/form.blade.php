@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <form action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($banner->exists) @method('PUT') @endif
        <div class="card-body">
            <div class="form-group">
                <label for="header">Heading <span class="text-danger">*</span></label>
                <input type="text" id="header" name="header" value="{{ old('header', $banner->header) }}" class="form-control @error('header') is-invalid @enderror" maxlength="255" required>
                @error('header')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="description">Description <span class="text-danger">*</span></label>
                <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" maxlength="2000" required>{{ old('description', $banner->description) }}</textarea>
                @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="image">Banner image {{ $banner->exists ? '' : '*' }}</label>
                <div class="custom-file">
                    <input type="file" id="image" name="image" class="custom-file-input @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/avif" data-image-input="#banner-preview" {{ $banner->exists ? '' : 'required' }}>
                    <label class="custom-file-label" for="image">Choose image</label>
                </div>
                @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <small class="form-text text-muted">JPG, PNG, WebP or AVIF; maximum 10 MB. A wide image is recommended.</small>
                <img id="banner-preview" src="{{ $banner->slider ? asset('storage/banners/'.$banner->slider) : '' }}" alt="Banner preview" class="img-thumbnail mt-3 {{ $banner->slider ? '' : 'd-none' }}" style="max-width:420px;max-height:220px;object-fit:cover">
            </div>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save banner</button>
        </div>
    </form>
</div>
@endsection
