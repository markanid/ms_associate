@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <form action="{{ $team->exists ? route('admin.team.update', $team) : route('admin.team.store') }}" method="POST" enctype="multipart/form-data">
        @csrf @if($team->exists) @method('PUT') @endif
        <div class="card-body">
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label for="name">Name <span class="text-danger">*</span></label><input type="text" id="name" name="name" value="{{ old('name', $team->name) }}" class="form-control @error('name') is-invalid @enderror" maxlength="50" required>@error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror</div></div>
                <div class="col-md-6"><div class="form-group"><label for="designation">Designation <span class="text-danger">*</span></label><input type="text" id="designation" name="designation" value="{{ old('designation', $team->designation) }}" class="form-control @error('designation') is-invalid @enderror" maxlength="100" required>@error('designation')<span class="invalid-feedback">{{ $message }}</span>@enderror</div></div>
            </div>
            <div class="row">
                @foreach(['facebook' => 'Facebook', 'twitter' => 'X / Twitter', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $field => $label)
                    <div class="col-md-6">
                        <div class="form-group"><label for="{{ $field }}">{{ $label }} URL</label><input type="url" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $team->{$field}) }}" class="form-control @error($field) is-invalid @enderror" placeholder="https://">@error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
                    </div>
                @endforeach
            </div>
            <div class="row align-items-end">
                <div class="col-md-7">
                    <div class="form-group"><label for="image">Photo {{ $team->exists ? '' : '*' }}</label><div class="custom-file"><input type="file" id="image" name="image" class="custom-file-input" accept="image/jpeg,image/png,image/webp,image/avif" data-image-input="#team-preview" {{ $team->exists ? '' : 'required' }}><label class="custom-file-label" for="image">Choose image</label></div>@error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                </div>
                <div class="col-md-5 text-center"><img id="team-preview" src="{{ $team->image ? asset('storage/teams/'.$team->image) : '' }}" alt="Team member preview" class="img-thumbnail {{ $team->image ? '' : 'd-none' }}" style="width:180px;height:180px;object-fit:cover"></div>
            </div>
        </div>
        <div class="card-footer text-right"><a href="{{ route('admin.team.index') }}" class="btn btn-secondary">Cancel</a> <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save team member</button></div>
    </form>
</div>
@endsection
