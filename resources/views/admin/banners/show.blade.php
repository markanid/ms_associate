@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="far fa-image mr-1"></i> {{ $banner->header }}</h3>
        <div class="card-tools">
            <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-info btn-sm"><i class="fas fa-edit mr-1"></i> Edit</a>
            <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <img src="{{ asset('storage/banners/'.$banner->slider) }}" alt="{{ $banner->header }}" class="img-fluid img-thumbnail">
            </div>
            <div class="col-lg-5">
                <dl>
                    <dt>Heading</dt>
                    <dd>{{ $banner->header }}</dd>
                    <dt>Description</dt>
                    <dd class="mb-0">{{ $banner->description }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
