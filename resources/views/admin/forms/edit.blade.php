@extends('admin.layout')

@section('title', 'Edit Form')
@section('page_title', 'Edit Form: ' . $form->title)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0">Form Details</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.forms.update', $form) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $form->title) }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" @selected($form->status === 'active')>Active</option>
                            <option value="inactive" @selected($form->status === 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0">Danger Zone</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.forms.delete', $form) }}" onsubmit="return confirm('This will delete the form and all its submissions!');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash"></i> Delete Form
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Form Fields</h6>
        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addFieldModal">
            <i class="bi bi-plus"></i> Add Field
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>Label</th>
                    <th>Type</th>
                    <th>Required</th>
                    <th>Order</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($form->fields as $field)
                <tr>
                    <td>{{ $field->label }}</td>
                    <td><small class="badge bg-info">{{ $field->type }}</small></td>
                    <td>{{ $field->required ? '✓' : '✗' }}</td>
                    <td>{{ $field->order }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">No fields configured</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Field Modal -->
<div class="modal fade" id="addFieldModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.forms.addField', $form) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Field</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="label" class="form-label">Field Label *</label>
                        <input type="text" class="form-control" id="label" name="label" required>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Field Type *</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Select type</option>
                            <option value="text">Text</option>
                            <option value="number">Number</option>
                            <option value="email">Email</option>
                            <option value="date">Date</option>
                            <option value="dropdown">Dropdown</option>
                            <option value="checkbox">Checkbox</option>
                        </select>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="required" name="required">
                        <label class="form-check-label" for="required">Required</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Field</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Convert boolean for form state
        const reqCheckbox = document.getElementById('required');
        if (reqCheckbox) reqCheckbox.checked = !!reqCheckbox.checked;
    });
</script>
@endsection
@endsection
