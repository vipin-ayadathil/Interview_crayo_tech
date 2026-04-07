@extends('admin.layout')

@section('title', 'Forms')
@section('page_title', 'Forms Management')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.forms.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create New Form
    </a>
</div>

<div class="card">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="mb-0">All Forms ({{ $forms->total() }})</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Fields</th>
                    <th>Submissions</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($forms as $form)
                <tr>
                    <td><strong>{{ $form->title }}</strong></td>
                    <td>
                        <span class="badge bg-{{ $form->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($form->status) }}
                        </span>
                    </td>
                    <td><small>{{ $form->fields()->count() }} fields</small></td>
                    <td><small>{{ $form->submissions()->count() }} submissions</small></td>
                    <td><small class="text-muted">{{ $form->created_at->format('M d, Y') }}</small></td>
                    <td>
                        <a href="{{ route('admin.forms.edit', $form) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.forms.delete', $form) }}" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete form?');">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">No forms found. <a href="{{ route('admin.forms.create') }}">Create one</a></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($forms->links())
    <div class="card-footer bg-light">
        {{ $forms->links() }}
    </div>
    @endif
</div>
@endsection
