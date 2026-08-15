@extends('admin.layout')

@section('content-header')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('teams.index')}}">{{$page}}</a></li>
                    <li class="breadcrumb-item active">{{$title}}</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('body')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users"></i> Create {{$page}}</h3>
        <a class="btn btn-dark btn-sm btn-flat float-right" href="{{route('teams.index')}}"><i class="fas fa-arrow-alt-circle-left"></i> Back</a>
    </div>
    <form method="post" action="{{ route('teams.update') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $team->id ?? '' }}">
        <div class="card-body">
            <div class="row">
                
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" tabindex="1" class="form-control" value="{{ !empty($team->name) ? $team->name : '' }}">
                        @if ($errors->has('name'))
                          <span class="text-danger">{{ $errors->first('name') }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Designation</label>
                        <input type="text" name="designation" tabindex="2" class="form-control" value="{{ !empty($team->designation) ? $team->designation : '' }}">
                        @if ($errors->has('designation'))
                          <span class="text-danger">{{ $errors->first('designation') }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Facebook</label>
                        <input type="text" name="facebook" tabindex="3" class="form-control" value="{{ !empty($team->facebook) ? $team->facebook : '' }}">
                        @if ($errors->has('facebook'))
                          <span class="text-danger">{{ $errors->first('facebook') }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Twitter</label>
                        <input type="text" name="twitter" tabindex="4" class="form-control" value="{{ !empty($team->twitter) ? $team->twitter : '' }}">
                        @if ($errors->has('twitter'))
                          <span class="text-danger">{{ $errors->first('twitter') }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group">
                        <label>LinkedIn</label>
                        <input type="text" name="linkedin" tabindex="5" class="form-control" value="{{ !empty($team->linkedin) ? $team->linkedin : '' }}">
                        @if ($errors->has('linkedin'))
                          <span class="text-danger">{{ $errors->first('linkedin') }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Instagram</label>
                        <input type="text" name="instagram" tabindex="6" class="form-control" value="{{ !empty($team->instagram) ? $team->instagram : '' }}">
                        @if ($errors->has('instagram'))
                          <span class="text-danger">{{ $errors->first('instagram') }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group">
                        <label>YouTube</label>
                        <input type="text" name="youtube" tabindex="7" class="form-control" value="{{ !empty($team->youtube) ? $team->youtube : '' }}">
                        @if ($errors->has('youtube'))
                          <span class="text-danger">{{ $errors->first('youtube') }}</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="customFile">Image</label>
                        <div id="photo_preview2" class="mt-2">
                            @if(!empty($team->image))
                                <img src="{{ asset('public/storage/teams/'.$team->image) }}" style="width: 150px; height: 150px; margin: 5px;">
                            @else
                                <img src="{{ asset('uploads/avatar.png') }}" style="width: 150px; height: 150px;">
                            @endif
                        </div><br>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile2" tabindex="8" name="image">
                                <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                            @if ($errors->has('image'))
                            <span class="text-danger">{{ $errors->first('image') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer" align="center">
            <button type="submit" id="submitBtn" tabindex="9" class="btn btn-primary  btn-flat"><i class="fas fa-save"></i> Save</button>
            <button type="reset" value="Reset" id="resetbtn" tabindex="10" class="btn btn-secondary  btn-flat"><i class="fas fa-undo-alt"></i> Reset</button>
            
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
$(function () {
    bsCustomFileInput.init();
     $('#customFile2').on('change', function() {
        let previewContainer = $('#photo_preview2');
        previewContainer.html('');

        Array.from(this.files).forEach(file => {
            let reader = new FileReader();
            reader.onload = function (e) {
                previewContainer.append(
                    `<img src="${e.target.result}" style="width: 150px; height: 150px; margin: 5px;">`
                );
            }
            reader.readAsDataURL(file);
        });

        let fileName = Array.from(this.files).map(f => f.name).join(', ');
        $(this).siblings('.custom-file-label').addClass("selected").html(fileName);
    });
    
    $.validator.setDefaults({
        submitHandler: function (form) {
            $('#submitBtn').prop('disabled', true); // Disable the submit button
            form.submit();
        }
    });
});
</script>
@endsection