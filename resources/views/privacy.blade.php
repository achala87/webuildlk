@section('title', 'Privacy policy')
@section('page_description', 'What personal information BuildLK collects, why, who sees it, and how to have it corrected or deleted.')
@php $loc = app()->getLocale(); $mail = 'achala.meddegama@gmail.com'; @endphp
<x-app-layout>
    <header class="page-head"><div class="wrap">
        <h1>Privacy policy</h1>
        <p class="lead">What we collect when you use buildlk.org, why, who sees it, and the choices you have.</p>
    </div></header>
    <div class="wrap narrow prose legal" lang="en">
        <p class="note">Last updated 25 December 2026</p>

        <h2>Who we are</h2>
        <p>BuildLK is a volunteer initiative by citizens of Sri Lanka. We decide how the information described here is used. For any question or request about your information, write to <a href="mailto:{{ $mail }}">{{ $mail }}</a>.</p>

        <h2>What we collect</h2>
        <ul>
            <li><strong>Your account.</strong> Your name, email address and password, plus a contact number and address if you choose to give them. Passwords are stored scrambled, so we can't read them.</li>
            <li><strong>Google sign-in.</strong> If you use "Continue with Google", we receive your name, email address, whether Google has confirmed that address, your profile picture link and your Google account ID. We store your name, email address and account ID. We never see your Google password.</li>
            <li><strong>Pledges.</strong> Which pledges you make and when. A pledge can show a political opinion, so please make one only if you are comfortable with us keeping it.</li>
            <li><strong>Ratings.</strong> What you write about an organization, including dates, services, the officers you name, scores, reference numbers, messages and any files you upload as evidence.</li>
            <li><strong>Organizations.</strong> Details you add about an organization.</li>
            <li><strong>Change records.</strong> When accounts, ratings, organizations or articles are added or changed, we record what changed, who did it, the time, the IP address and the browser used.</li>
            <li><strong>Technical records.</strong> Like most websites, our hosting provider handles your IP address and browser details to deliver pages and keep the service secure.</li>
            <li><strong>Visit statistics.</strong> Only if you accept analytics cookies. See <a href="#cookies">Cookies</a>.</li>
        </ul>

        <h2>Why we use it</h2>
        <ul>
            <li>To run your account and let you pledge, rate and add organizations.</li>
            <li>To review ratings and report concerns to organizations and authorities.</li>
            <li>To prevent misuse, fix problems and keep a record of changes.</li>
            <li>To understand which pages are useful, if you accept analytics.</li>
        </ul>
        <p>We rely on your consent for pledges, ratings, Google sign-in and analytics, and on our legitimate interest in keeping the site secure and accurate for the technical and change records. We don't sell your information or use it for advertising.</p>

        <h2>Who sees it</h2>
        <ul>
            <li><strong>Our volunteers</strong> who run the site and review ratings.</li>
            <li><strong>The organization you rated, and higher authorities where relevant.</strong> If you tick the box to send your rating with your information, we may pass on everything you entered. If you don't tick it, we may still report what happened, but without your name or contact details.</li>
            <li><strong>Railway</strong>, which hosts the site and its database.</li>
            <li><strong>Google</strong>, if you use Google sign-in or accept analytics.</li>
            <li><strong>Anyone the law requires</strong> us to give information to.</li>
        </ul>
        <p>These companies may store and process information outside Sri Lanka. Files you upload as evidence can be opened by anyone who has the file's exact link, so don't upload anything you wouldn't want a reviewer or the organization to see. Articles are public and show the author's name.</p>

        <h2>How we use information from Google</h2>
        <p>We use the information Google gives us only to create your BuildLK account and sign you in. We don't use it for advertising, sell it, or share it with anyone except as described on this page. We ask only for your basic profile and email address, and have no access to your Gmail, Drive, contacts or other Google data. You can remove BuildLK's access at any time in your <a href="https://myaccount.google.com/connections" rel="noopener">Google Account</a>. That doesn't delete your BuildLK account, so write to us if you want that too.</p>

        <h2 id="cookies">Cookies</h2>
        <table>
            <thead><tr><th scope="col">Cookie</th><th scope="col">What it does</th><th scope="col">How long</th></tr></thead>
            <tbody>
                <tr><td>buildlk_session, XSRF-TOKEN and one with a random name</td><td>Keep you signed in and protect forms. The site needs these.</td><td>30 days</td></tr>
                <tr><td>remember_web_…</td><td>Keeps you signed in if you tick "Remember me".</td><td>Up to 400 days</td></tr>
                <tr><td>cookie_choice</td><td>Remembers whether you accepted analytics.</td><td>6 months</td></tr>
                <tr><td>_ga, _ga_…</td><td>Google Analytics visit statistics. Set only if you accept.</td><td>Up to 2 years</td></tr>
            </tbody>
        </table>
        <p>Google Analytics doesn't load unless you accept it. You can change your mind at any time: <button type="button" class="linkish" data-cookie-settings>open cookie settings</button>.</p>

        <h2>How long we keep it</h2>
        <p>We keep your account, pledges and ratings until you ask us to delete them or they are no longer needed for the reasons above. Change records are kept to protect the site's accuracy. Deleted information can remain in backup copies for a while before they are replaced.</p>

        <h2>Your choices and rights</h2>
        <p>You can ask us for a copy of your information, to correct it, to delete it, or to stop using it, and you can withdraw consent at any time. Write to <a href="mailto:{{ $mail }}">{{ $mail }}</a> from the email address on your account. Sometimes we may have to keep part of it, for example where the law requires, and we will tell you if so. You can also contact the <a href="https://www.dpa.gov.lk/" rel="noopener">Data Protection Authority of Sri Lanka</a>.</p>

        <h2>Security</h2>
        <p>The site uses an encrypted connection, only approved administrators can open the admin area, and passwords are stored scrambled. No website is completely secure, so please use a password you don't use elsewhere.</p>

        <h2>Changes</h2>
        <p>If we change this policy, we will update this page and the date at the top. Your use of the site is also covered by our <a href="{{ route('terms', $loc) }}">terms of service</a>.</p>
    </div>
</x-app-layout>
