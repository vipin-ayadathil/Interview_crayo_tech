@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-people" style="font-size: 2rem; color: #0d6efd;"></i>
                <h6 class="card-title mt-3">Total Users</h6>
                <p class="card-text" style="font-size: 1.5rem; font-weight: bold;">{{ $totalUsers }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-clipboard-check" style="font-size: 2rem; color: #198754;"></i>
                <h6 class="card-title mt-3">Total Forms</h6>
                <p class="card-text" style="font-size: 1.5rem; font-weight: bold;">{{ $totalForms }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-inbox" style="font-size: 2rem; color: #fd7e14;"></i>
                <h6 class="card-title mt-3">Total Submissions</h6>
                <p class="card-text" style="font-size: 1.5rem; font-weight: bold;">{{ $totalSubmissions }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.forms.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Create Form</a>
                <a href="{{ route('admin.import.index') }}" class="btn btn-info"><i class="bi bi-upload"></i> Import Submissions</a>
                <a href="{{ route('admin.export.index') }}" class="btn btn-success"><i class="bi bi-download"></i> Export Submissions</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary"><i class="bi bi-people"></i> View Users</a>
            </div>
        </div>
    </div>
</div>
@endsection
