@extends('admin.layout')

@section('title', 'Organization reviews')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header p-0">
                <h3 class="card-title px-4 pt-4">Organization reviews</h3>

                <div class="px-2 mt-2">
                    <ul class="breadcrumb mt-3 py-3 px-4 rounded" style="background-color: #e9ecef!important;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active">Organization reviews</li>
                    </ul>

                    <div class="row justify-content-end mt-4 mb-4 px-3">
                        <div class="col-md-4">
                            <form method="get" action="{{ route('admin.organization-reviews.index') }}" class="input-group">
                                <input type="search" name="search" class="form-control" placeholder="Search descriptions" value="{{ $search }}">
                                <div class="input-group-append">
                                    <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>@include('admin.partials.sort-link', ['column' => 'description', 'label' => 'Description'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'created_at', 'label' => 'Date'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'organization_id', 'label' => 'Organization'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'created_by_user_id', 'label' => 'User name'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'status', 'label' => 'Status'])</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>{{ \Illuminate\Support\Str::limit($review->description, 120) }}</td>
                            <td>{{ $review->created_at }}</td>
                            <td>{{ $review->organization?->title }}</td>
                            <td>{{ $review->user?->name }}</td>
                            <td>
                                @if ((int) $review->status === 1)
                                    <span class="badge badge-success">Processed</span>
                                @else
                                    <span class="badge badge-warning">Pending</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.organization-reviews.edit', $review) }}" class="btn text-primary mt-1" title="Review"><i class="icon-pencil"></i></a>
                                <form method="post" action="{{ route('admin.organization-reviews.destroy', $review) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this review? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-danger mt-1" title="Delete"><i class="icon-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No reviews found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="m-auto pt-3 pr-3">
                {{ $reviews->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
@endsection
