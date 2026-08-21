@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <form action="{{ route('admin.meta_data.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="title">Site title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $metaData->title) }}" class="form-control @error('title') is-invalid @enderror" maxlength="2000" required>
                @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="desciption">Meta description <span class="text-danger">*</span></label>
                <textarea id="desciption" name="desciption" rows="4" class="form-control @error('desciption') is-invalid @enderror" maxlength="2000" required>{{ old('desciption', $metaData->desciption) }}</textarea>
                @error('desciption')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="keyword">Keywords <span class="text-danger">*</span></label>
                <textarea id="keyword" name="keyword" rows="3" class="form-control @error('keyword') is-invalid @enderror" maxlength="2000" required>{{ old('keyword', $metaData->keyword) }}</textarea>
                @error('keyword')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="row">
                <div class="col-md-7">
                    <div class="form-group">
                        <label for="og_image">Open Graph image {{ $metaData->exists ? '' : '*' }}</label>
                        <div class="custom-file">
                            <input type="file" id="og_image" name="og_image" class="custom-file-input" accept="image/jpeg,image/png,image/webp,image/avif" data-image-input="#meta-preview" {{ $metaData->exists ? '' : 'required' }}>
                            <label class="custom-file-label" for="og_image">Choose image</label>
                        </div>
                        @error('og_image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-5 text-center">
                    <img id="meta-preview" src="{{ $metaData->og_image ? asset('storage/meta_datas/'.$metaData->og_image) : '' }}" alt="Open Graph image preview" class="img-thumbnail {{ $metaData->og_image ? '' : 'd-none' }}" style="max-width:260px;max-height:180px;object-fit:cover">
                </div>
            </div>
        </div>
        <div class="card-footer text-right">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save meta data</button>
        </div>
    </form>
</div>
@endsection
