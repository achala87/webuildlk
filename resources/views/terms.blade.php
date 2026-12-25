@section('title', 'Terms of service')
@section('page_description', 'The rules for using BuildLK: accounts, pledges, ratings and the content you share.')
@php $loc = app()->getLocale(); $mail = 'achala.meddegama@gmail.com'; @endphp
<x-app-layout>
    <header class="page-head"><div class="wrap">
        <h1>Terms of service</h1>
        <p class="lead">The rules for using buildlk.org. By creating an account or submitting anything to the site, you agree to them.</p>
    </div></header>
    <div class="wrap narrow prose legal" lang="en">
        <p class="note">Last updated 25 December 2026</p>

        <h2>What BuildLK is</h2>
        <p>BuildLK is a volunteer initiative by citizens of Sri Lanka. The site is free to use. We are not a government body, a law firm or an emergency service, and rating an organization here is not a formal legal complaint. If you need urgent help or must meet a legal deadline, contact the right authority directly.</p>

        <h2>Your account</h2>
        <ul>
            <li>Give accurate details, and use only your own account.</li>
            <li>Keep your password safe, and tell us if you think someone else has used your account.</li>
            <li>We may suspend or remove accounts that are fake, misused or break these terms.</li>
        </ul>

        <h2>Pledges</h2>
        <p>A pledge is your own voluntary statement. It isn't a vote, a contract or membership of any party, and nobody may make one in your name.</p>

        <h2>Ratings and evidence</h2>
        <ul>
            <li>Describe only what you experienced yourself or honestly believe to be true.</li>
            <li>Keep to facts. A false accusation about a named person can harm them, and you may be legally responsible for it.</li>
            <li>Don't share other people's private information unless it is needed to explain what happened.</li>
            <li>Upload only files you have the right to share.</li>
        </ul>
        <p>Volunteers review ratings and may report them to the organization or to higher authorities. We can't promise that every rating will be reviewed, reported or answered. Our <a href="{{ route('privacy', $loc) }}">privacy policy</a> explains what is passed on.</p>

        <h2>What isn't allowed</h2>
        <ul>
            <li>Threats, harassment, hate speech, or calls for violence.</li>
            <li>False, misleading or repeated submissions, or posing as someone else.</li>
            <li>Anything illegal, or that infringes someone else's rights.</li>
            <li>Harmful files, automated sign-ups, or attempts to break into or disrupt the site.</li>
        </ul>

        <h2>Your content and ours</h2>
        <p>What you submit stays yours. You allow us to store, review, summarize and share it for the purposes described in these terms and the privacy policy. We may edit, decline or remove content. You may share links to our pages and quote our articles with credit to BuildLK and the author.</p>

        <h2>Articles and information</h2>
        <p>Articles give their authors' views. We try to keep information accurate, but it may be incomplete or out of date, and it isn't legal, financial or professional advice. We aren't responsible for other websites we link to.</p>

        <h2>Our responsibility</h2>
        <p>Volunteers run this site, and we provide it as it is. It may sometimes be unavailable or contain mistakes. As far as the law allows, we aren't responsible for losses that come from using it or relying on what other people submit. Nothing here removes rights the law gives you.</p>

        <h2>Leaving</h2>
        <p>You can stop using the site at any time. To close your account, write to <a href="mailto:{{ $mail }}">{{ $mail }}</a>.</p>

        <h2>Changes and law</h2>
        <p>If we change these terms, we will update this page and the date at the top. The laws of Sri Lanka apply to them.</p>
        <p>Questions? Write to <a href="mailto:{{ $mail }}">{{ $mail }}</a>.</p>
    </div>
</x-app-layout>
