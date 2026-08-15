@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <form action="{{ route('admin.contact.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label>Phone numbers <span class="text-danger">*</span></label>
                    <div id="phone-list">
                        @foreach(old('phones', $contact->phones ?: ['']) as $phone)
                            <div class="input-group mb-2 contact-row"><input type="text" name="phones[]" value="{{ $phone }}" class="form-control" maxlength="30" required><div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-row" aria-label="Remove phone"><i class="fas fa-minus"></i></button></div></div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row" data-list="#phone-list" data-name="phones[]" data-type="text" data-maxlength="30"><i class="fas fa-plus mr-1"></i> Add phone</button>
                    @error('phones')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    @error('phones.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label>Email addresses</label>
                    <div id="email-list">
                        @foreach(old('emails', $contact->emails ?: ['']) as $email)
                            <div class="input-group mb-2 contact-row"><input type="email" name="emails[]" value="{{ $email }}" class="form-control" maxlength="255"><div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-row" aria-label="Remove email"><i class="fas fa-minus"></i></button></div></div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row" data-list="#email-list" data-name="emails[]" data-type="email" data-maxlength="255"><i class="fas fa-plus mr-1"></i> Add email</button>
                    @error('emails.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            <hr>
            <div class="form-group">
                <label for="address">Address <span class="text-danger">*</span></label>
                <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror" maxlength="500" required>{{ old('address', $contact->address) }}</textarea>
                @error('address')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="location">Google Maps embed URL</label>
                <input type="url" id="location" name="location" value="{{ old('location', $contact->location) }}" class="form-control @error('location') is-invalid @enderror" placeholder="https://www.google.com/maps/embed?...">
                <small class="form-text text-muted">Paste only the HTTPS URL from the map iframe's <code>src</code> attribute.</small>
                @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="row">
                @foreach(['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'twitter' => 'X / Twitter', 'youtube' => 'YouTube'] as $field => $label)
                    <div class="col-md-6"><div class="form-group"><label for="{{ $field }}">{{ $label }} URL</label><input type="url" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $contact->{$field}) }}" class="form-control @error($field) is-invalid @enderror" placeholder="https://">@error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror</div></div>
                @endforeach
            </div>
        </div>
        <div class="card-footer text-right"><button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save contact section</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('.add-row').on('click', function () {
        const list = $($(this).data('list'));
        if (list.find('.contact-row').length >= 5) return;
        const row = $('<div class="input-group mb-2 contact-row"><input class="form-control"><div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-row" aria-label="Remove"><i class="fas fa-minus"></i></button></div></div>');
        row.find('input').attr({name: $(this).data('name'), type: $(this).data('type'), maxlength: $(this).data('maxlength')});
        if ($(this).data('name') === 'phones[]') row.find('input').prop('required', true);
        list.append(row);
    });
    $(document).on('click', '.remove-row', function () {
        const list = $(this).closest('[id$="-list"]');
        if (list.attr('id') === 'phone-list' && list.find('.contact-row').length === 1) {
            list.find('input').val('').focus();
            return;
        }
        $(this).closest('.contact-row').remove();
    });
});
</script>
@endpush
