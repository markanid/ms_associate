@extends('admin.layout')

@section('body')
<div class="row">
    @php
        $cards = [
            ['Banners', $bannerCount, 'admin.banners.index', 'far fa-image', 'info'],
            ['About', $aboutConfigured ? 'Ready' : 'Not set', 'admin.about.edit', 'fas fa-info-circle', $aboutConfigured ? 'success' : 'warning'],
            ['Services', $serviceCount, 'admin.services.index', 'fas fa-briefcase', 'primary'],
            ['Team', $teamCount, 'admin.team.index', 'fas fa-users', 'teal'],
            ['Contact', $contactConfigured ? 'Ready' : 'Not set', 'admin.contact.edit', 'fas fa-address-book', $contactConfigured ? 'success' : 'warning'],
        ];
    @endphp
    @foreach($cards as [$label, $value, $route, $icon, $color])
        <div class="col-lg col-md-4 col-sm-6">
            <a href="{{ route($route) }}" class="text-dark">
                <div class="info-box">
                    <span class="info-box-icon bg-{{ $color }} elevation-1"><i class="{{ $icon }}"></i></span>
                    <div class="info-box-content"><span class="info-box-text">{{ $label }}</span><span class="info-box-number">{{ $value }}</span></div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="card card-primary card-outline mt-3">
    <div class="card-header"><h3 class="card-title">Content management</h3></div>
    <div class="card-body"><p class="mb-0">Use the menu to maintain the five active website sections. Additional sections remain outside this panel until the next phase.</p></div>
</div>
@endsection
