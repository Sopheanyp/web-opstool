<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Why SSL Certificate Monitoring Matters</h2>
    <p>
        An expired or misconfigured TLS certificate is one of the fastest ways to take a production web application offline. Modern browsers display a full-page <code class="font-mono text-sm">NET::ERR_CERT_DATE_INVALID</code> or <code class="font-mono text-sm">SSL_ERROR_BAD_CERT_DOMAIN</code> warning, while automated API clients, payment webhooks, and mobile apps immediately abort connections.
    </p>
    <p>
        Even when you rely on Let's Encrypt and Certbot for 90-day automated renewals, silent failures happen regularly. Common culprits include DNS A/AAAA records pointing to a new load balancer, Cloudflare proxy rules blocking ACME HTTP-01 challenges, or Nginx not reloading after a renewed certificate is written to disk.
    </p>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">How to Check SSL Certificate Expiry with OpenSSL</h2>
    <p>
        You can verify the exact certificate served on port <code class="font-mono text-sm">443</code> from any Linux or macOS terminal using <code class="font-mono text-sm">openssl s_client</code>. Always pass <code class="font-mono text-sm">-servername</code> so Server Name Indication (SNI) selects the right virtual host on shared servers or CDNs.
    </p>

    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code>echo | openssl s_client -servername example.com -connect example.com:443 2&gt;/dev/null \
  | openssl x509 -noout -subject -issuer -dates -ext subjectAltName</code></pre>

    <p>
        This command outputs four critical fields:
    </p>
    <ul class="list-disc pl-6 space-y-1.5 text-sm sm:text-base">
        <li><strong>Subject &amp; SANs:</strong> Confirms the exact hostnames and wildcards (such as <code class="font-mono text-xs">*.example.com</code>) covered by the certificate.</li>
        <li><strong>Issuer:</strong> Identifies the intermediate Certificate Authority (for example, Let's Encrypt <code class="font-mono text-xs">R10</code> or DigiCert).</li>
        <li><strong>notBefore / notAfter:</strong> Shows the UTC validity window. Aim to renew when 30 days remain.</li>
    </ul>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-2">Checking a Specific Origin IP Before DNS Cutover</h3>
    <p>
        When migrating servers, you can test the new server's certificate before updating public DNS by connecting directly to the origin IP while keeping the domain in <code class="font-mono text-sm">-servername</code>:
    </p>
    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code>echo | openssl s_client -servername example.com -connect 203.0.113.10:443 2&gt;/dev/null \
  | openssl x509 -noout -dates</code></pre>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Diagnosing &amp; Fixing Incomplete SSL Certificate Chains</h2>
    <p>
        A classic production bug is a certificate that works in Chrome on your laptop but fails in <code class="font-mono text-sm">curl</code>, Android apps, or background workers with <code class="font-mono text-sm">unable to verify the first certificate</code>. This happens when your web server sends only the leaf certificate instead of the full chain containing the intermediate CA.
    </p>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">1. Inspect the Chain Returned by Your Server</h3>
    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code>openssl s_client -showcerts -servername example.com -connect example.com:443 &lt;/dev/null</code></pre>
    <p>
        In a healthy TLS handshake, the output lists at least two certificates: depth <code class="font-mono text-sm">0</code> (your domain leaf certificate) and depth <code class="font-mono text-sm">1</code> (the intermediate CA). If you only see depth <code class="font-mono text-sm">0</code>, the intermediate is missing.
    </p>

    <h3 class="text-lg font-semibold text-slate-900 dark:text-white pt-1">2. Point Nginx to <code class="font-mono text-base">fullchain.pem</code></h3>
    <p>
        In Nginx, always reference <code class="font-mono text-sm">fullchain.pem</code> rather than <code class="font-mono text-sm">cert.pem</code>, then validate and reload:
    </p>
    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code>ssl_certificate     /etc/letsencrypt/live/example.com/fullchain.pem;
ssl_certificate_key /etc/letsencrypt/live/example.com/privkey.pem;</code></pre>
    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code>sudo nginx -t &amp;&amp; sudo systemctl reload nginx</code></pre>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Quick Troubleshooting Checklist</h2>
    <ul class="list-disc pl-6 space-y-1.5 text-sm sm:text-base">
        <li><strong>Certificate renewed on disk, old expiry shown online:</strong> Run <code class="font-mono text-xs">sudo systemctl reload nginx</code> or add a Certbot <code class="font-mono text-xs">--deploy-hook</code> to reload automatically.</li>
        <li><strong>Hostname mismatch on <code class="font-mono text-xs">www</code> subdomain:</strong> Re-issue the certificate with both <code class="font-mono text-xs">-d example.com -d www.example.com</code> in the SAN list.</li>
        <li><strong>Cloudflare or reverse proxy in front:</strong> Check both the edge certificate and your origin server certificate to avoid <code class="font-mono text-xs">526 Invalid SSL Certificate</code> errors.</li>
    </ul>
</section>
