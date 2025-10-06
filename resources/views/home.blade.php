@extends('layouts.app')

@section('title', 'Home - MyApp')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row align-items-center py-5">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold">Welcome to MyBaggy</h1>
            <p class="lead">A powerful and intuitive application that helps you manage your tasks efficiently.</p>
            <div class="mt-4">
                <a href="#" class="btn btn-primary btn-lg me-2">Get Started</a>
                <a href="#" class="btn btn-outline-secondary btn-lg">Learn More</a>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="https://via.placeholder.com/500x300" alt="Hero Image" class="img-fluid rounded">
        </div>
    </div>

    <!-- Features Section -->
    <div class="row py-5">
        <div class="col-12 text-center mb-5">
            <h2>Why Choose MyApp?</h2>
            <p class="text-muted">Discover the features that make us different</p>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-bolt fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Fast & Reliable</h5>
                    <p class="card-text">Lightning-fast performance with 99.9% uptime guarantee.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Secure</h5>
                    <p class="card-text">Enterprise-grade security to protect your data.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                    <h5 class="card-title">User-Friendly</h5>
                    <p class="card-text">Intuitive interface designed for all skill levels.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection