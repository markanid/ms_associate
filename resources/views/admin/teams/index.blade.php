@extends('admin.layout')

@section('body')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users mr-1"></i> Team members</h3>
        <a href="{{ route('admin.team.create') }}" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus mr-1"></i> Add member</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th style="width:90px">Photo</th><th>Name</th><th>Designation</th><th class="text-right" style="width:150px">Actions</th></tr></thead>
            <tbody>
            @forelse($teams as $member)
                <tr>
                    <td><img src="{{ asset('storage/teams/'.$member->image) }}" alt="{{ $member->name }}" class="img-thumbnail" style="width:60px;height:60px;object-fit:cover"></td>
                    <td>{{ $member->name }}</td><td>{{ $member->designation }}</td>
                    <td class="text-right">
                        <a href="{{ route('admin.team.edit', $member) }}" class="btn btn-info btn-sm" aria-label="Edit {{ $member->name }}"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.team.destroy', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this team member?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" aria-label="Delete {{ $member->name }}"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No team members yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
