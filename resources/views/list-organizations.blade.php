@section('title', 'Rate Sri Lankan organizations')
@section('page_description', 'Rating organizations helps them improve services. Share your experience of government and private organizations in Sri Lanka.')
@php $loc = app()->getLocale(); @endphp
<x-app-layout>
    <header class="page-head">
        <div class="wrap">
            <h1>Select an organization to add a rating</h1>
            <p class="lead">Rating organizations helps them improve services.</p>
        </div>
    </header>
    <div class="wrap">
        @if (session('sucessrating'))
            <div class="alert alert-success" role="status">{{ session('sucessrating') }}</div>
        @endif

        <div class="org-tools">
            <input id="org-search" class="form-control" type="search" placeholder="Search by name or district" aria-label="Search by name or district">
            <p>Can't find it? <a href="{{ route('add-organization', $loc) }}">Add the organization</a>, then rate it.</p>
        </div>

        <ul class="orgs">
            @foreach ($organizations as $org)
                @php $token = Crypt::encryptString($org->id); @endphp
                <li data-find="{{ Str::lower($org->title.' '.$org->district) }}">
                    <div>
                        <a class="name" href="{{ url($loc.'/view-organization-rating-review/'.urlencode($org->title)) }}">{{ $org->title }}</a>
                        <span>{{ $org->district }}</span>
                    </div>
                    <a href="{{ url($loc.'/edit-organization/'.$token) }}">Edit</a>
                    <a class="btn-main small" href="{{ url($loc.'/rate-organization/'.$token) }}">Rate</a>
                </li>
            @endforeach
        </ul>
        <p id="org-none" hidden>No organization matches that. Check the spelling, or add it using the link above.</p>
    </div>
    @push('scripts')
    <script>
      document.getElementById('org-search').addEventListener('input', function () {
        var q = this.value.trim().toLowerCase(), shown = 0;
        document.querySelectorAll('.orgs li').forEach(function (li) {
          li.hidden = li.dataset.find.indexOf(q) === -1;
          if (!li.hidden) shown++;
        });
        document.getElementById('org-none').hidden = shown > 0;
      });
    </script>
    @endpush
</x-app-layout>
