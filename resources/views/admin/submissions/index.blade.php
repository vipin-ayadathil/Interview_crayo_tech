@extends('admin.layout')

@section('title', 'Submissions')
@section('page_title', 'Form Submissions')

@section('content')
<div class="mb-3">
    <form method="GET" action="{{ route('admin.submissions.index') }}" class="d-flex gap-2">
        <select name="form_id" class="form-select" style="max-width: 300px;" onchange="this.form.submit();">
            <option value="">-- All Forms --</option>
            @foreach ($forms as $f)
                <option value="{{ $f->id }}" @selected(request('form_id') == $f->id)>{{ $f->title }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">Submissions {{ $selectedForm ? '- ' . $selectedForm->title : '' }} ({{ $submissions->total() }})</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Form</th>
                    <th>Data</th>
                    <th>Submitted</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($submissions as $submission)
                <tr>
                    <td>#{{ $submission->id }}</td>
                    <td>{{ $submission->form->title }}</td>
                    <td>
                        <small>
                            @foreach ($submission->data as $key => $value)
                                <strong>{{ $key }}:</strong> {{ substr($value, 0, 20) }}{{ strlen($value) > 20 ? '...' : '' }}<br>
                            @endforeach
                        </small>
                    </td>
                    <td><small class="text-muted">{{ $submission->created_at->format('M d, Y H:i') }}</small></td>
                    <td>
                        <form method="POST" action="{{ route('admin.submissions.delete', $submission) }}" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">No submissions found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($submissions->links())
    <div class="card-footer bg-light">
        {{ $submissions->links() }}
    </div>
    @endif
</div>
@endsection
