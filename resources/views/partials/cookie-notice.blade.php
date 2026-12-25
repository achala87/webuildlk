@php $si = app()->getLocale() === 'si'; @endphp
<section id="cookie-notice" class="cookies" aria-label="{{ $si ? 'කුකී' : 'Cookies' }}" hidden>
    <div class="wrap">
        <p>
            @if ($si)
                මෙම වෙබ් අඩවිය ක්‍රියා කිරීමට අවශ්‍ය කුකී භාවිතා කරයි. ඔබ එකඟ වුවහොත් පමණක්, පිටු භාවිතය තේරුම් ගැනීමට Google Analytics ද භාවිතා කරමු.
            @else
                We use cookies the site needs to work. With your permission, we also use Google Analytics to see which pages are useful.
            @endif
            <a href="{{ route('privacy', app()->getLocale()) }}#cookies">{{ $si ? 'වැඩි විස්තර' : 'Read more' }}</a>
        </p>
        <div>
            <button type="button" class="btn-main" data-cookies="yes">{{ $si ? 'එකඟ වෙමි' : 'Accept analytics' }}</button>
            <button type="button" class="btn-main" data-cookies="no">{{ $si ? 'එපා' : 'Reject' }}</button>
        </div>
    </div>
</section>
<script>
  (function () {
    var ID = 'G-NCEW4KDEWZ', box = document.getElementById('cookie-notice'), loaded = false;
    var secure = location.protocol === 'https:' ? '; secure' : '';
    function choice() { return (document.cookie.match(/(?:^|; )cookie_choice=(yes|no)/) || [])[1]; }
    function analytics() {
      window['ga-disable-' + ID] = false;
      if (loaded) return;
      loaded = true;
      window.dataLayer = window.dataLayer || [];
      window.gtag = function () { dataLayer.push(arguments); };
      gtag('js', new Date());
      gtag('config', ID);
      var s = document.createElement('script');
      s.async = true; s.src = 'https://www.googletagmanager.com/gtag/js?id=' + ID;
      document.head.appendChild(s);
    }
    function clearAnalytics() {
      window['ga-disable-' + ID] = true;
      var host = location.hostname.replace(/^www\./, '');
      document.cookie.split('; ').forEach(function (c) {
        var name = c.split('=')[0];
        if (!/^_ga/.test(name)) return;
        ['', '; domain=' + location.hostname, '; domain=.' + host].forEach(function (d) {
          document.cookie = name + '=; path=/; max-age=0' + d;
        });
      });
    }
    box.addEventListener('click', function (e) {
      var pick = e.target.getAttribute('data-cookies');
      if (!pick) return;
      document.cookie = 'cookie_choice=' + pick + '; path=/; max-age=15552000; samesite=lax' + secure;
      box.hidden = true;
      if (pick === 'yes') analytics(); else clearAnalytics();
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('[data-cookie-settings]')) return;
      box.hidden = false;
      box.querySelector('button').focus();
    });
    if (choice() === 'yes') analytics(); else if (!choice()) box.hidden = false;
  })();
</script>
