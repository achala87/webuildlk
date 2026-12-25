@section('title', 'BuildLK is a citizen initiative to gather patriotic citizens')
@section('page_description', "A citizen initiative from independent Sri Lankans with a plan to sustainably develop Sri Lanka as a corruption free world leader with socialist, democratic, republican, environmental and technocratic values based on justice, meritocracy, pragmatic leadership, practically corruption free state by empowering the brightest citizens to govern value added industry and agriculture and ICT.")
@section('page_keywords', 'Sri Lanka Development, Sustainable Sri Lanka, Reject corruption in Sri Lanka, Sri Lanka patriots, Citizen activism Sri Lanka, Value added economy Sri Lanka, How to develop Sri Lanka')
@section('page_author', 'Achala Arunalu Meddegama')
@php $loc = app()->getLocale(); @endphp
<x-app-layout>
    <div class="home-head">
        <div class="wrap">
            <h1>{{ __('home_page_title') }}</h1>
            <a class="btn-main" href="{{ route('anti-corruption', $loc) }}">Make a pledge</a>
        </div>
    </div>

    {{-- The four rooms of the BuildLK house, walls laid out as in the logo --}}
    <div class="wrap house">
        <div class="rooms">
            @foreach ([
                ['list-organizations', 'rate_org'],
                ['anti-corruption', 'pledge'],
                ['value-added-economy', 'value_added'],
                ['centralized-cities-environment', 'dev_plan'],
            ] as [$to, $key])
                <section class="room">
                    <h2><a href="{{ route($to, $loc) }}">{{ __($key.'_home_page_title') }}</a></h2>
                    <p>{{ __($key.'_home_page_description') }}</p>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
