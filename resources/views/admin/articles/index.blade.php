@extends('admin.layout')

@section('title', 'Articles')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header p-0">
                <h3 class="card-title px-4 pt-4">Articles</h3>

                <div class="px-2 mt-2">
                    <ul class="breadcrumb mt-3 py-3 px-4 rounded" style="background-color: #e9ecef!important;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active">Articles</li>
                    </ul>

                    <div class="row justify-content-between mt-4 mb-4 px-3">
                        <div class="col-md-4">
                            <a href="{{ route('admin.articles.create') }}" class="btn btn-success">Create article</a>
                        </div>
                        <div class="col-md-4">
                            <form method="get" action="{{ route('admin.articles.index') }}" class="input-group">
                                <input type="search" name="search" class="form-control" placeholder="Search titles" value="{{ $search }}">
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
                        <th>@include('admin.partials.sort-link', ['column' => 'title', 'label' => 'Title'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'image', 'label' => 'Image'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'created_at', 'label' => 'Created at'])</th>
                        <th>User name</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td><a target="_blank" href="/en/read-article/{{ $article->slug }}">{{ $article->title }}</a></td>
                            <td>
                                @if ($article->image && $article->image !== '0')
                                    <a target="_blank" href="/storage/{{ $article->image }}"><img class="rounded-circle img-fluid" width="50" height="50" src="/storage/{{ $article->image }}" alt=""></a>
                                @endif
                            </td>
                            <td>{{ $article->created_at }}</td>
                            <td>{{ $article->user?->name }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn text-primary mt-1" title="Edit"><i class="icon-pencil"></i></a>
                                <form method="post" action="{{ route('admin.articles.destroy', $article) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this article? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-danger mt-1" title="Delete"><i class="icon-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No articles found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="m-auto pt-3 pr-3">
                {{ $articles->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
@endsection
