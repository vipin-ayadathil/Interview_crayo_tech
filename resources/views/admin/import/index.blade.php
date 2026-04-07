@extends('admin.layout')

@section('title', 'Import')
@section('page_title', 'Import Submissions')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">Upload CSV File</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.import.preview') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="form_id" class="form-label">Select Form *</label>
                        <select class="form-select @error('form_id') is-invalid @enderror" id="form_id" name="form_id" required>
                            <option value="">-- Choose Form --</option>
                            @foreach ($forms as $form)
                                <option value="{{ $form->id }}">{{ $form->title }}</option>
                            @endforeach
                        </select>
                        @error('form_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="csv" class="form-label">CSV File *</label>
                        <input type="file" class="form-control @error('csv') is-invalid @enderror" id="csv" name="csv" accept=".csv" required>
                        <small class="text-muted d-block mt-1">Required columns: Name, Email, Phone (or match your form fields)</small>
                        @error('csv') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Preview Import
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-light">
                <h6 class="mb-0">CSV Format Example</h6>
            </div>
            <div class="card-body">
                <code style="font-size: 0.85rem; white-space: pre-wrap;">Name,Email,Phone
John Doe,john@example.com,1234567890
Jane Smith,jane@example.com,0987654321</code>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">Instructions</h6>
            </div>
            <div class="card-body">
                <p><strong>How to import submissions:</strong></p>
                <ol>
                    <li>Select the form you want to import submissions to</li>
                    <li>Upload a CSV file with matching field names</li>
                    <li>Review the preview (valid and invalid rows)</li>
                    <li>Confirm to import only valid rows</li>
                </ol>
                <p class="text-muted mt-3"><small>Invalid rows with validation errors will be shown separately. You can choose to proceed with only the valid data.</small></p>
            </div>
        </div>
    </div>
</div>
@endsection
