/*
 * Real-user Core Web Vitals collector (LCP, INP, CLS) for Admin → SXO Management.
 * Vanilla JS, no cookies, no IP address, no user id: one small beacon when the visitor leaves or hides the page.
 * Config comes from window.__sxo = { endpoint, path } (printed only on pages with monitoring switched on).
 */
(function () {
    'use strict';
    var cfg = window.__sxo;
    if (!cfg || !cfg.endpoint || !window.PerformanceObserver || !navigator.sendBeacon) { return; }

    var lcp = null, cls = 0, sessionValue = 0, sessionEntries = [], interactions = {}, sent = false;

    function observe(type, cb, opts) {
        try {
            var po = new PerformanceObserver(function (list) { list.getEntries().forEach(cb); });
            po.observe(Object.assign({ type: type, buffered: true }, opts || {}));
        } catch (e) { /* metric not supported by this browser */ }
    }

    // LCP: the last largest-contentful-paint entry before the first user input
    observe('largest-contentful-paint', function (e) { lcp = e.renderTime || e.loadTime || e.startTime; });

    // CLS: largest "session window" of layout shifts (gap < 1 s, window < 5 s), ignoring shifts right after input
    observe('layout-shift', function (e) {
        if (e.hadRecentInput) { return; }
        var first = sessionEntries[0], last = sessionEntries[sessionEntries.length - 1];
        if (sessionEntries.length && e.startTime - last.startTime < 1000 && e.startTime - first.startTime < 5000) {
            sessionValue += e.value; sessionEntries.push(e);
        } else { sessionValue = e.value; sessionEntries = [e]; }
        if (sessionValue > cls) { cls = sessionValue; }
    });

    // INP: the slowest interaction (98th percentile once there are 50+ interactions)
    observe('event', function (e) {
        if (!e.interactionId) { return; }
        if (!interactions[e.interactionId] || e.duration > interactions[e.interactionId]) { interactions[e.interactionId] = e.duration; }
    }, { durationThreshold: 40 });

    function inp() {
        var d = Object.keys(interactions).map(function (k) { return interactions[k]; }).sort(function (a, b) { return b - a; });
        if (!d.length) { return null; }
        return d[Math.min(d.length - 1, Math.floor(d.length / 50))];
    }

    function send() {
        if (sent) { return; }
        var m = {}, i = inp();
        if (lcp !== null) { m.lcp = Math.round(lcp); }
        if (i !== null) { m.inp = Math.round(i); }
        if (lcp !== null) { m.cls = Math.round(cls * 10000) / 10000; }   // CLS is only meaningful once the page painted
        if (!Object.keys(m).length) { return; }
        sent = true;
        var body = JSON.stringify({ path: cfg.path, device: window.matchMedia('(max-width: 767px)').matches ? 'mobile' : 'desktop', m: m });
        navigator.sendBeacon(cfg.endpoint, new Blob([body], { type: 'text/plain;charset=UTF-8' }));
    }

    document.addEventListener('visibilitychange', function () { if (document.visibilityState === 'hidden') { send(); } });
    window.addEventListener('pagehide', send);
})();
