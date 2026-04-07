@extends('admin.layout')

@section('title', 'Export')
@section('page_title', 'Export Submissions')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">Export Form Submissions to CSV</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.export.download') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="form_id" class="form-label">Select Form to Export *</label>
                        <select class="form-select @error('form_id') is-invalid @enderror" id="form_id" name="form_id" required>
                            <option value="">-- Choose Form --</option>
                            @foreach ($forms as $form)
                                <option value="{{ $form->id }}">
                                    {{ $form->title }} ({{ $form->submissions()->count() }} submissions)
                                </option>
                            @endforeach
                        </select>
                        @error('form_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-info">
                        <strong>Note:</strong> The exported CSV will include all submissions with field names as headers.
                    </div>

                    <button type="submit" class="btn btn-success" style="min-width: 200px;">
                        <i class="bi bi-download"></i> Download CSV
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-light">
                <h6 class="mb-0">Export Information</h6>
            </div>
            <div class="card-body">
                <p><strong>What will be exported?</strong></p>
                <ul>
                    <li>All submissions for the selected form</li>
                    <li>CSV headers matching form field labels</li>
                    <li>Complete submission data in rows</li>
                </ul>
                <p class="mt-3"><strong>Exported File Name:</strong> <code>form_title_submissions.csv</code></p>
            </div>
        </div>
    </div>
</div>
@endsection
