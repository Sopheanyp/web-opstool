<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Understanding the 5-Field Crontab Format</h2>
    <p>
        Linux <code class="font-mono text-sm">cron</code> schedules recurring background tasks—database backups, log rotation, SSL renewals, and Laravel's <code class="font-mono text-sm">schedule:run</code>—using a compact 5-field expression followed by the command to execute:
    </p>

    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code>┌───────────── minute (0 - 59)
│ ┌───────────── hour (0 - 23)
│ │ ┌───────────── day of month (1 - 31)
│ │ │ ┌───────────── month (1 - 12)
│ │ │ │ ┌───────────── day of week (0 - 6, Sunday = 0 or 7)
│ │ │ │ │
* * * * * /path/to/command &gt;&gt; /var/log/job.log 2&gt;&amp;1</code></pre>

    <p>
        Special operators let you express ranges and intervals cleanly: <code class="font-mono text-sm">*</code> matches every value, <code class="font-mono text-sm">*/5</code> runs every 5 units, <code class="font-mono text-sm">1-5</code> specifies an inclusive range (e.g., Monday through Friday), and <code class="font-mono text-sm">0,30</code> matches comma-separated values.
    </p>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Common Production Crontab Examples</h2>
    <pre class="overflow-x-auto rounded-xl bg-slate-900 border border-slate-800 p-4 font-mono text-xs sm:text-sm text-slate-100"><code># Run Laravel scheduler every minute
* * * * * cd /var/www/html &amp;&amp; /usr/bin/php artisan schedule:run &gt;&gt; /dev/null 2&gt;&amp;1

# Run a health check or queue monitor every 5 minutes
*/5 * * * * /usr/local/bin/check-health.sh &gt;&gt; /var/log/health.log 2&gt;&amp;1

# Daily database backup at 02:30 AM
30 2 * * * /usr/local/bin/backup-db.sh &gt;&gt; /var/log/backup.log 2&gt;&amp;1

# Weekly cleanup every Sunday at 04:00 AM
0 4 * * 0 /usr/bin/find /tmp -type f -mtime +7 -delete

# Weekdays (Mon-Fri) at 09:00 AM
0 9 * * 1-5 /usr/local/bin/daily-report.sh</code></pre>
</section>

<section class="space-y-3">
    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">4 Common Cron Pitfalls &amp; How to Avoid Them</h2>
    <ul class="list-disc pl-6 space-y-2 text-sm sm:text-base">
        <li><strong>Minimal <code class="font-mono text-xs">PATH</code> environment:</strong> Cron runs with a bare environment (often <code class="font-mono text-xs">PATH=/usr/bin:/bin</code>). Always use absolute paths to binaries like <code class="font-mono text-xs">/usr/bin/php</code> or <code class="font-mono text-xs">/usr/local/bin/node</code>.</li>
        <li><strong>Unredirected output filling disk space:</strong> Without <code class="font-mono text-xs">&gt;&gt; /dev/null 2&gt;&amp;1</code> (or a dedicated log file), cron attempts to email every stdout/stderr line to the local user's mailbox.</li>
        <li><strong>Overlapping long-running jobs:</strong> If a job takes 6 minutes on a <code class="font-mono text-xs">*/5</code> schedule, two instances will collide. Wrap critical scripts with <code class="font-mono text-xs">flock -n /tmp/job.lock</code> or Laravel's <code class="font-mono text-xs">-&gt;withoutOverlapping()</code>.</li>
        <li><strong>Server timezone vs. UTC:</strong> Cron evaluates schedules in the system timezone (<code class="font-mono text-xs">timedatectl</code>). Verify whether your host runs in UTC before scheduling maintenance windows.</li>
    </ul>
</section>
