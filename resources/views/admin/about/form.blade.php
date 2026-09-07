@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="welcome">Welcome message <span class="text-danger">*</span></label>
                <textarea id="welcome" name="welcome" rows="3" class="form-control @error('welcome') is-invalid @enderror" required>{{ old('welcome', $about->welcome) }}</textarea>
                @error('welcome')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="glimbse">Company overview <span class="text-danger">*</span></label>
                <textarea id="glimbse" name="glimbse" rows="4" class="form-control @error('glimbse') is-invalid @enderror" required>{{ old('glimbse', $about->glimbse) }}</textarea>
                @error('glimbse')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="our_journey">Our journey <span class="text-danger">*</span></label>
                <textarea id="our_journey" name="our_journey" rows="5" class="form-control @error('our_journey') is-invalid @enderror" required>{{ old('our_journey', $about->our_journey) }}</textarea>
                @error('our_journey')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="mission">Mission <span class="text-danger">*</span></label>
                        <textarea id="mission" name="mission" rows="5" class="form-control @error('mission') is-invalid @enderror" required>{{ old('mission', $about->mission) }}</textarea>
                        @error('mission')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="vision">Vision <span class="text-danger">*</span></label>
                        <textarea id="vision" name="vision" rows="5" class="form-control @error('vision') is-invalid @enderror" required>{{ old('vision', $about->vision) }}</textarea>
                        @error('vision')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="image">About image</label>
                        <div class="custom-file">
                            <input type="file" id="image" name="image" class="custom-file-input @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/avif" data-image-input="#about-preview">
                            <label class="custom-file-label" for="image">Choose image</label>
                        </div>
                        @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <img id="about-preview" src="{{ $about->image ? asset('storage/abouts/'.$about->image) : '' }}" alt="About preview" class="img-thumbnail mt-3 {{ $about->image ? '' : 'd-none' }}" style="max-width:280px;max-height:220px;object-fit:cover">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="image_2">About image 2</label>
                        <div class="custom-file">
                            <input type="file" id="image_2" name="image_2" class="custom-file-input @error('image_2') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/avif" data-image-input="#about-preview-2">
                            <label class="custom-file-label" for="image_2">Choose image</label>
                        </div>
                        @error('image_2')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <img id="about-preview-2" src="{{ $about->image_2 ? asset('storage/abouts/'.$about->image_2) : '' }}" alt="About preview 2" class="img-thumbnail mt-3 {{ $about->image_2 ? '' : 'd-none' }}" style="max-width:280px;max-height:220px;object-fit:cover">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-right"><button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save about section</button></div>
    </form>
</div>
@endsection
