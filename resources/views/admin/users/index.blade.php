@extends('admin.layout')

@section('title', 'Users')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header p-0">
                <h3 class="card-title px-4 pt-4">Users</h3>

                <div class="px-2 mt-2">
                    <ul class="breadcrumb mt-3 py-3 px-4 rounded" style="background-color: #e9ecef!important;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active">Users</li>
                    </ul>

                    <form method="get" action="{{ route('admin.users.index') }}" class="row mt-4 mb-4 px-3 align-items-center">
                        <div class="col-md-4 text-muted">{{ number_format($users->total()) }} {{ Str::plural('account', $users->total()) }}</div>
                        <div class="col-md-4 my-1">
                            <select name="show" class="form-control" aria-label="Show" onchange="this.form.submit()">
                                @foreach ($filters as $key => $label)
                                    <option value="{{ $key }}" @selected($filter === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 my-1">
                            <div class="input-group">
                                <input type="search" name="search" class="form-control" placeholder="Search name, email or phone" aria-label="Search name, email or phone" value="{{ $search }}">
                                <div class="input-group-append">
                                    <button class="btn btn-default" type="submit" aria-label="Search"><i class="fa fa-search"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>@include('admin.partials.sort-link', ['column' => 'name', 'label' => 'Name'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'email', 'label' => 'Email'])</th>
                        <th>Contact</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'created_at', 'label' => 'Joined'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'pledges', 'label' => 'Pledges'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'ratings', 'label' => 'Ratings'])</th>
                        <th>@include('admin.partials.sort-link', ['column' => 'articles', 'label' => 'Articles'])</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td style="overflow-wrap: anywhere; min-width: 10rem">
                                {{ Str::limit($user->name, 80) }}
                                @if ($user->is_superuser)<span class="badge badge-success">Admin</span>@endif
                                @if ($user->google)<span class="badge badge-info">Google</span>@endif
                            </td>
                            <td class="text-nowrap">
                                {{ Str::limit($user->email, 60) }}
                                @if (! $user->email_verified_at)<br><small class="text-muted">Not verified</small>@endif
                            </td>
                            <td style="overflow-wrap: anywhere; min-width: 10rem">{{ Str::limit($user->contact_no, 40) }}@if ($user->address)<br><small class="text-muted">{{ Str::limit($user->address, 80) }}</small>@endif</td>
                            <td class="text-nowrap">{{ $user->created_at?->format('j M Y') }}</td>
                            <td>{{ $user->pledges }}</td>
                            <td>{{ $user->ratings }}</td>
                            <td>{{ $user->articles }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No accounts match.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="m-auto pt-3 pr-3">
                {{ $users->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
@endsection
