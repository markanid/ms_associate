@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-briefcase mr-1"></i> {{ $service->name }}</h3>
        <div class="card-tools">
            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-info btn-sm"><i class="fas fa-edit mr-1"></i> Edit</a>
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-5 mb-3 mb-lg-0">
                <img src="{{ asset('storage/services/'.$service->image) }}" alt="{{ $service->image_alt_tag }}" class="img-fluid img-thumbnail">
            </div>
            <div class="col-lg-7">
                <dl>
                    <dt>Name</dt>
                    <dd>{{ $service->name }}</dd>
                    <dt>Featured</dt>
                    <dd><span class="badge badge-{{ $service->featured ? 'success' : 'secondary' }}">{{ $service->featured ? 'Yes' : 'No' }}</span></dd>
                    <dt>Keywords</dt>
                    <dd>{{ $service->keyword ?: '—' }}</dd>
                    <dt>Description</dt>
                    <dd class="mb-0">{!! $service->description !!}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
