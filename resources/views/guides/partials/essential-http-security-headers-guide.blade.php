<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Why HTTP Security Headers Are Your First Line of Defense</h2>
    <p>
        Even with valid HTTPS and clean application code, browsers rely on HTTP response headers to know which security policies to enforce. Adding six lightweight headers at your web server or reverse proxy layer eliminates entire classes of attacks—including SSL stripping, clickjacking, MIME-type confusion, and unauthorized script injection—with near-zero performance overhead.
    </p>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">The 6 Essential HTTP Security Headers</h2>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">1. Strict-Transport-Security (HSTS)</h3>
    <p>
        Instructs browsers to connect exclusively over HTTPS for the specified duration (<code class="font-mono text-sm">max-age</code> in seconds), preventing protocol-downgrade attacks on public Wi-Fi networks. Only enable <code class="font-mono text-sm">includeSubDomains</code> once every subdomain supports TLS.
    </p>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">2. Content-Security-Policy (CSP)</h3>
    <p>
        Restricts which origins can execute scripts, load stylesheets, or embed frames, sharply reducing the blast radius of Cross-Site Scripting (XSS) vulnerabilities. Start with <code class="font-mono text-sm">Content-Security-Policy-Report-Only</code> in staging if you load third-party scripts or analytics.
    </p>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">3. X-Frame-Options</h3>
    <p>
        Prevents your pages from being embedded inside a malicious <code class="font-mono text-sm">&lt;iframe&gt;</code> on another domain (clickjacking). Use <code class="font-mono text-sm">SAMEORIGIN</code> if your own site uses frames, or <code class="font-mono text-sm">DENY</code> otherwise.
    </p>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">4. X-Content-Type-Options</h3>
    <p>
        Setting <code class="font-mono text-sm">nosniff</code> stops browsers from guessing MIME types and executing uploaded text or image files as JavaScript.
    </p>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">5. Referrer-Policy</h3>
    <p>
        Controls how much URL path information is sent in the <code class="font-mono text-sm">Referer</code> header when users click outbound links. <code class="font-mono text-sm">strict-origin-when-cross-origin</code> protects query parameters and internal paths while preserving basic origin analytics.
    </p>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">6. Permissions-Policy</h3>
    <p>
        Explicitly disables sensitive browser APIs (such as camera, microphone, and geolocation) that your application does not use.
    </p>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Copy-Paste Nginx Security Headers Configuration</h2>
    <p>
        Add these directives inside your Nginx <code class="font-mono text-sm">server</code> block. Always include the <code class="font-mono text-sm">always</code> keyword so headers are also sent on <code class="font-mono text-sm">4xx</code> and <code class="font-mono text-sm">5xx</code> responses:
    </p>

    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code>add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Permissions-Policy "camera=(), microphone=(), geolocation=()" always;
add_header Content-Security-Policy "default-src 'self'; img-src 'self' https: data:; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline';" always;</code></pre>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">Watch Out for Nginx <code class="font-mono text-base">add_header</code> Inheritance</h3>
    <p>
        A well-known Nginx gotcha: if a nested <code class="font-mono text-sm">location</code> block (such as a static asset caching rule) defines its own <code class="font-mono text-sm">add_header</code> directive, Nginx drops all <code class="font-mono text-sm">add_header</code> directives inherited from the parent <code class="font-mono text-sm">server</code> block. Keep shared headers in a snippet file (e.g., <code class="font-mono text-sm">include snippets/security-headers.conf;</code>) and verify live responses with <code class="font-mono text-sm">curl -I https://yourdomain.com</code>.
    </p>
</section>
