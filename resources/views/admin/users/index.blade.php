@extends('admin.layout')

@section('title', 'Users')
@section('page_title', 'Users Management')

@section('content')
<div class="card">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="mb-0">All Users ({{ $users->total() }})</h6>
        <span class="badge bg-primary">{{ $users->count() }} on page</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><small class="text-muted">{{ $user->created_at->format('M d, Y') }}</small></td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.delete', $user) }}" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete user?');">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">No users found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->links())
    <div class="card-footer bg-light">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
