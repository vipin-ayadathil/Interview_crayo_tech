@extends('admin.layout')

@section('title', 'Import Preview')
@section('page_title', 'Import Preview - ' . $form->title)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="alert alert-info">
            <strong>Total Rows:</strong> {{ count($valid) + count($invalid) }} | 
            <strong>Valid:</strong> {{ count($valid) }} | 
            <strong>Invalid:</strong> {{ count($invalid) }}
        </div>
    </div>
</div>

@if (count($invalid) > 0)
<div class="card mb-3">
    <div class="card-header bg-danger text-white">
        <h6 class="mb-0">Invalid Rows ({{ count($invalid) }})</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Row</th>
                    <th>Data</th>
                    <th>Errors</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invalid as $row)
                <tr>
                    <td>#{{ $row['rowNum'] }}</td>
                    <td><small>{{ implode(', ', array_slice($row['data'], 0, 2)) }}...</small></td>
                    <td>
                        <small class="text-danger">
                            @foreach ($row['errors'] as $field => $error)
                                <strong>{{ $field }}:</strong> {{ $error }}<br>
                            @endforeach
                        </small>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card mb-3">
    <div class="card-header bg-success text-white">
        <h6 class="mb-0">Valid Rows ({{ count($valid) }}) - Ready to Import</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Row</th>
                    @foreach ($valid[0]['data'] ?? [] as $key => $value)
                        <th><small>{{ $key }}</small></th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($valid as $row)
                <tr>
                    <td>#{{ $row['rowNum'] }}</td>
                    @foreach ($row['data'] as $value)
                        <td><small>{{ $value }}</small></td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex gap-2">
    <form method="POST" action="{{ route('admin.import.store') }}" style="display: inline;">
        @csrf
        <input type="hidden" name="form_id" value="{{ $form->id }}">
        @foreach ($valid as $idx => $row)
            <input type="hidden" name="rows[]" value="{{ json_encode($row['data']) }}">
        @endforeach
        <button type="submit" class="btn btn-success" @disabled(count($valid) === 0)>
            <i class="bi bi-check-circle"></i> Import {{ count($valid) }} Valid Rows
        </button>
    </form>
    <a href="{{ route('admin.import.index') }}" class="btn btn-secondary">Cancel</a>
</div>
@endsection
