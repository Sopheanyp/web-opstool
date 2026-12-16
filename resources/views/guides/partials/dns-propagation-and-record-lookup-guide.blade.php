<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">What Is DNS Propagation &amp; Why Does It Take Time?</h2>
    <p>
        When you update a DNS record at your registrar or DNS provider, there is no central broadcast that instantly updates every resolver on the Internet. Instead, recursive resolvers—operated by ISPs, corporate networks, Cloudflare (<code class="font-mono text-sm">1.1.1.1</code>), and Google (<code class="font-mono text-sm">8.8.8.8</code>)—cache DNS answers locally for a duration defined by each record's <strong>TTL (Time To Live)</strong> in seconds.
    </p>
    <p>
        If your old <code class="font-mono text-sm">A</code> record had a TTL of <code class="font-mono text-sm">3600</code> (1 hour), any resolver that queried your domain 5 minutes ago will keep returning the old IP address for the remaining 55 minutes. Knowing how to query both authoritative nameservers and public recursive resolvers lets you separate genuine propagation delay from a misconfigured zone file.
    </p>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Essential DNS Record Types Explained</h2>
    <ul class="list-disc pl-6 space-y-2 text-sm sm:text-base">
        <li><strong>A &amp; AAAA Records:</strong> Point a hostname to an IPv4 (<code class="font-mono text-xs">A</code>) or IPv6 (<code class="font-mono text-xs">AAAA</code>) address.</li>
        <li><strong>CNAME Record:</strong> Aliases one hostname to another target domain (such as <code class="font-mono text-xs">www.example.com</code> pointing to a CDN or PaaS endpoint). Per DNS RFC rules, a <code class="font-mono text-xs">CNAME</code> cannot sit on the root apex alongside <code class="font-mono text-xs">NS</code> or <code class="font-mono text-xs">MX</code> records.</li>
        <li><strong>MX Record:</strong> Routes incoming email to mail exchangers ordered by numeric priority. Lower values (e.g., <code class="font-mono text-xs">10</code>) are tried before higher backup values (<code class="font-mono text-xs">20</code>).</li>
        <li><strong>TXT Record:</strong> Stores structured metadata for domain verification, SPF (<code class="font-mono text-xs">v=spf1 ...</code>), DKIM public keys, and DMARC policies.</li>
        <li><strong>NS Record:</strong> Identifies the authoritative nameservers responsible for answering queries for your domain.</li>
    </ul>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">How to Query DNS Records with <code class="font-mono text-xl">dig</code></h2>
    <p>
        The <code class="font-mono text-sm">dig</code> command is the standard CLI utility for inspecting live DNS responses, TTL countdowns, and authoritative answers.
    </p>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">1. Check A, MX, and TXT Records</h3>
    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code>dig +noall +answer example.com A
dig +noall +answer example.com MX
dig +noall +answer example.com TXT</code></pre>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">2. Compare Recursive Resolvers vs. Authoritative Nameservers</h3>
    <p>
        First find your authoritative nameservers, then query one of them directly to confirm your zone edit was published:
    </p>
    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code># Find authoritative nameservers
dig +short example.com NS

# Query an authoritative nameserver directly (bypasses recursive cache)
dig @ns1.example-dns.com example.com A +noall +answer

# Compare against public recursive resolvers
dig @1.1.1.1 example.com A +noall +answer
dig @8.8.8.8 example.com A +noall +answer</code></pre>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Zero-Downtime DNS Migration Best Practices</h2>
    <ul class="list-disc pl-6 space-y-1.5 text-sm sm:text-base">
        <li><strong>Lower TTL 24 hours before cutover:</strong> Reduce the TTL from <code class="font-mono text-xs">3600</code> or <code class="font-mono text-xs">14400</code> down to <code class="font-mono text-xs">60</code>–<code class="font-mono text-xs">300</code> seconds a day ahead so cached entries expire quickly during the switch.</li>
        <li><strong>Keep both servers online during the window:</strong> Keep the old server serving traffic (or proxying to the new origin) until the old TTL has fully elapsed.</li>
        <li><strong>Verify SPF and DKIM after changing hosts:</strong> A missing <code class="font-mono text-xs">TXT</code> or <code class="font-mono text-xs">MX</code> record is a frequent cause of bounced transactional emails after a DNS provider migration.</li>
    </ul>
</section>
