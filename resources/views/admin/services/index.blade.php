@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-briefcase mr-1"></i> Services</h3>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus mr-1"></i> Add service</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th style="width:90px">Image</th><th>Name</th><th>Featured</th><th>Description</th><th class="text-right" style="width:150px">Actions</th></tr></thead>
            <tbody>
            @forelse($services as $service)
                <tr>
                    <td><img src="{{ asset('storage/services/'.$service->image) }}" alt="{{ $service->image_alt_tag }}" class="img-thumbnail" style="width:72px;height:48px;object-fit:cover"></td>
                    <td>{{ $service->name }}</td>
                    <td>{!! $service->featured ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-secondary">No</span>' !!}</td>
                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($service->description), 80) }}</td>
                    <td class="text-right">
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-info btn-sm" aria-label="Edit {{ $service->name }}"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" aria-label="Delete {{ $service->name }}"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No services yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
