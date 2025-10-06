@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('page-title', 'Dashboard')

@section('page-actions')
    <div class="btn-group me-2">
        <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
    </div>
    <button type="button" class="btn btn-sm btn-primary">
        <i class="fas fa-plus"></i> New Item
    </button>
@endsection

@section('content')
<div class="row">
    <!-- Dito ilalagay ang user-specific content -->
    @auth
        <div class="col-12">
            <div class="alert alert-info">
                <h5>Welcome, {{ Auth::user()->name }}!</h5>
                <p class="mb-0">Your personalized dashboard content will appear here.</p>
            </div>
        </div>
    @endauth
</div>
@endsection