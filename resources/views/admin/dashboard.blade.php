@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Articles</h4>
                    <h2 class="text-dark mb-3">{{ number_format($articleCount) }}</h2>
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-primary">Manage</a>
                    <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-success">New article</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Organization reviews</h4>
                    <h2 class="text-dark mb-3">{{ number_format($reviewCount) }}</h2>
                    <p class="text-muted mb-3">{{ number_format($pendingReviewCount) }} pending</p>
                    <a href="{{ route('admin.organization-reviews.index') }}" class="btn btn-sm btn-outline-primary">Manage</a>
                </div>
            </div>
        </div>
    </div>
@endsection
