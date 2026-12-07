<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Renders the 5 diagnostic tool pages (placeholder shells until each tool is built).
 */
class ToolController extends Controller
{
    public function ssl(): View
    {
        return $this->renderPlaceholder(
            'SSL / TLS Certificate Checker',
            'Inspect SSL/TLS certificate validity, chain, SANs, and expiration dates.',
            'Tool #1 (SSL Checker) is ready to be implemented next.'
        );
    }

    public function dns(): View
    {
        return $this->renderPlaceholder(
            'DNS Record Lookup',
            'Query A, AAAA, MX, TXT, CNAME, NS, and SOA records for any public domain.',
            'Tool #2 (DNS Lookup) will be implemented in an upcoming step.'
        );
    }

    public function headers(): View
    {
        return $this->renderPlaceholder(
            'HTTP Security Headers Analyzer',
            'Analyze HSTS, Content-Security-Policy, and other HTTP security headers.',
            'Tool #3 (Security Headers) will be implemented in an upcoming step.'
        );
    }

    public function password(): View
    {
        return $this->renderPlaceholder(
            'Cryptographic Password Generator',
            'Generate high-entropy passwords and passphrases securely in your browser.',
            'Tool #4 (Password Generator) will be implemented in an upcoming step.'
        );
    }

    public function nginxCron(): View
    {
        return $this->renderPlaceholder(
            'Nginx & Cron Config Generator',
            'Generate clean Nginx server blocks and human-readable Cron schedules.',
            'Tool #5 (Nginx & Cron Generator) will be implemented in an upcoming step.'
        );
    }

    private function renderPlaceholder(string $title, string $description, string $statusMessage): View
    {
        return view('tools.placeholder', compact('title', 'description', 'statusMessage'));
    }
}
