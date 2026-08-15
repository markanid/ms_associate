@extends('admin.layout')

@section('body')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="current_password">Current password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('current_password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password">New password</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                        <small class="form-text text-muted">Use at least 10 characters with upper/lowercase letters and a number.</small>
                        @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group mb-0">
                        <label for="password_confirmation">Confirm new password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                    </div>
                </div>
                <div class="card-footer text-right"><button class="btn btn-primary" type="submit"><i class="fas fa-save mr-1"></i> Update password</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
