@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="far fa-image mr-1"></i> Website banners</h3>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus mr-1"></i> Add banner</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th style="width:90px">Image</th><th>Heading</th><th>Description</th><th class="text-right" style="width:150px">Actions</th></tr></thead>
            <tbody>
            @forelse($banners as $banner)
                <tr>
                    <td><img src="{{ asset('storage/banners/'.$banner->slider) }}" alt="" class="img-thumbnail" style="width:72px;height:48px;object-fit:cover"></td>
                    <td><a href="{{ route('admin.banners.show', $banner) }}">{{ $banner->header }}</a></td>
                    <td>{{ \Illuminate\Support\Str::limit($banner->description, 90) }}</td>
                    <td class="text-right">
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-info btn-sm" aria-label="Edit {{ $banner->header }}"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this banner?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit" aria-label="Delete {{ $banner->header }}"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No banners yet. Add the first banner to populate the homepage.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
