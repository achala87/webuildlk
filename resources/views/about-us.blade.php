@section('title', 'About us')
@section('page_description', 'BuildLK is a volunteer effort by citizens of Sri Lanka and a few expatriates from a diverse range of professions to face the reality of government led corruption and national failures by providing information and proactive solutions')
@section('page_keywords', 'Sri Lankan citizens, volunteering for nation building, uplift sri lanka, corruption free sri lanka, about the people behind buildlk')
@section('page_author', 'Volunteers of buildlk')
@php
    // A flat group: the order changes on every page load
    $people = collect([
        ['img' => 'achala.jpeg', 'name' => 'Achala Arunalu', 'role' => 'ICT Professional, entrepreneur and nature conservationist', 'mail' => 'achala.meddegama@gmail.com', 'bio' => [
            'Over 12 years experience in IT and is the founder of Reforest Sri Lanka. In addition to IT Achala has experience in high tech. Agriculture, Tourism and Social Entrepreneurship. He worked at a government organization for nearly two years where he experienced government regulations and bureaucracy which has provided some insights into process overhauls necessary for transparent and efficient public administration.',
            'Achala also volunteered with independent political movements at their early stages (usually supporting environmental policy development) such as NPM and saw how ill-funded and mismanaged their operations are, and how larger parties thwart genuine efforts by sending saboteurs. Achala is a founder of the 225apitaepa campaign which was begun after the 56 day period when the parliament did not function in 2018 when the Mahinda Rajapakse lead opposition and Maithripala Sirisena tried to replace Ranil Wickremasinghe as the Prime Minister, revealing yet again how connected they all are, furthering his belief that all existing political forces and their families should be completely replaced at the highest levels to correct Sri Lanka\'s current desperate situation.',
        ]],
        ['img' => 'madhura.jpeg', 'name' => 'Madhura Rasanjaya', 'role' => 'Telecommunications Engineer, father and social activist', 'mail' => 'madhura.somaweera@gmail.com', 'bio' => [
            'Over 14 years in Telecommunications as a senior manager. He is an avid social worker in his spare time volunteering with the Cancer hospital, Reforest Sri Lanka, Local Dhamma school.',
        ]],
        ['img' => 'shiran.jpeg', 'name' => 'Shiran Vidanapathirana', 'role' => 'Lawyer, Husband and Seeker of a just society', 'mail' => 'shirankandy@gmail.com', 'bio' => [
            'Is a lawyer and an academic lecturer at the University of Peradeniya. He is a promoter of public interest litigation and supports social work and is a committee member of Reforest Sri Lanka',
        ]],
        ['img' => 'jayantha.jpeg', 'name' => 'Jayantha Sirisena', 'role' => 'Software Engineer, father and humanitarian', 'mail' => 'jayanthakgjls@gmail.com', 'bio' => [
            'Jayantha is a self-made technology professional with a BSc from CSE, University of Moratuwa. He is a regular reforester with Reforest Sri Lanka and supports other humanitarian causes such as public healthcare and social support schemes.',
        ]],
        ['img' => 'nalika.png', 'name' => 'Nalika Ulapane', 'role' => 'Research scientist - BSc.Engineering, PhD', 'mail' => 'nalika.ulapane@gmail.com', 'bio' => [
            'Nalika is a researcher from Australia. He received a B.Sc. degree in electrical and electronic engineering from the University of Peradeniya, Sri Lanka, in 2011, and a Ph.D. degree in electrical and electronics engineering from the University of Technology Sydney (UTS), Australia, in 2016.',
            'He has then gone on to serve research fellowships at UTS and the University of Melbourne. His research work has revolved around mathematical modeling, machine learning, sensor technologies, and infrastructure robotics.',
        ]],
    ])->shuffle();
@endphp
<x-app-layout>
    <header class="page-head">
        <div class="wrap">
            <h1>About us</h1>
            <p class="lead">BuildLK is a volunteer effort by citizens of Sri Lanka and a few expatriates from a diverse range of professions to face the reality of government led corruption and national failures by providing information and proactive solutions.</p>
        </div>
    </header>
    <div class="wrap">
        <p class="intro">The people behind #buildlk are average citizens of Sri Lanka. The order of member profiles changes on each page load - we are a flat group who follow a merit based system for decision making.</p>
        @foreach ($people as $p)
            <section class="person">
                <img src="{{ asset('assets/profiles/'.$p['img']) }}" alt="{{ $p['name'] }}" width="160" height="190" loading="lazy">
                <div>
                    <h2>{{ $p['name'] }}</h2>
                    <p class="role">{{ $p['role'] }}</p>
                    @foreach ($p['bio'] as $line)
                        <p>{{ $line }}</p>
                    @endforeach
                    <a href="mailto:{{ $p['mail'] }}">{{ $p['mail'] }}</a>
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>
