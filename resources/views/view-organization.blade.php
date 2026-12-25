@section('title', $organization->title)
@php $loc = app()->getLocale(); @endphp
<x-app-layout>
    <header class="page-head">
        <div class="wrap">
            <h1>{{ $organization->title }}</h1>
            @if ($organization->description)<p class="lead">{{ $organization->description }}</p>@endif
        </div>
    </header>
    <div class="wrap narrow">
        <dl class="facts">
            @foreach ([
                'District' => $organization->district,
                'Organization type' => $organization->org_type,
                'Emails' => $organization->emails,
                'Contact numbers' => $organization->contact_numbers,
                'Address' => $organization->address,
                'Reporting / related ministry' => $organization->related_ministry,
            ] as $label => $value)
                @if (filled($value))<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endif
            @endforeach
        </dl>
        <div class="actions">
            <a class="btn-main" href="{{ url($loc.'/rate-organization/'.Crypt::encryptString($organization->id)) }}">Rate this organization</a>
            <a href="{{ route('list-organizations', $loc) }}">All organizations</a>
        </div>
    </div>
</x-app-layout>
