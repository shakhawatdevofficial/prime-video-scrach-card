@extends('layouts.admin')

@section('title', 'Docs')
@section('page_title', 'cPanel Deployment & Cron Job Guide')

@push('styles')
<style>
    .docs-wrap { max-width: 820px; display: flex; flex-direction: column; gap: 18px; }
    .doc-title { font-size: 16px; font-weight: 800; color: var(--color-ink); margin-bottom: 8px; }
    .doc-text { font-size: 13px; color: var(--color-muted); line-height: 1.65; margin-bottom: 10px; }
    .doc-list { padding-left: 18px; font-size: 13px; color: var(--color-muted); line-height: 1.7; }
    .doc-list strong { color: var(--color-ink); }
    .code-box {
        background-color: #141415;
        border: 1px solid var(--color-hairline);
        border-radius: 10px;
        padding: 12px 14px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12px;
        color: #4ade80;
        overflow-x: auto;
        white-space: pre-wrap;
        word-break: break-all;
        margin-top: 8px;
    }
</style>
@endpush

@section('content')
    <div class="docs-wrap">
        <div class="panel-card">
            <h2 class="doc-title">1. Upload Project &amp; Set Document Root</h2>
            <ul class="doc-list">
                <li>Zip your Laravel project (excluding <code>node_modules</code>) and upload it to cPanel File Manager, then extract it.</li>
                <li>Point your domain/subdomain Document Root to the <strong><code>/public</code></strong> folder of the project.</li>
                <li>Ensure PHP version is <strong>8.2+</strong> with <code>pdo_mysql</code>, <code>mbstring</code>, <code>openssl</code>, <code>tokenizer</code>, and <code>curl</code> extensions enabled.</li>
            </ul>
        </div>

        <div class="panel-card">
            <h2 class="doc-title">2. Database &amp; .env Configuration</h2>
            <p class="doc-text">Create a MySQL Database &amp; User in cPanel, then update your <code>.env</code> file:</p>
            <div class="code-box">APP_NAME="Coupon Card Platform"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_cpanel_db
DB_USERNAME=your_cpanel_user
DB_PASSWORD=your_cpanel_password

QUEUE_CONNECTION=database</div>
        </div>

        <div class="panel-card">
            <h2 class="doc-title">3. Run Migrations &amp; Seeder (Terminal / SSH)</h2>
            <div class="code-box">php artisan migrate --force
php artisan db:seed --class=UserSeeder
php artisan optimize</div>
        </div>

        <div class="panel-card">
            <h2 class="doc-title">4. Required cPanel Cron Jobs</h2>
            <p class="doc-text">Go to <strong>cPanel &rarr; Cron Jobs</strong> and add these two cron jobs (replace <code>/home/USER/public_html</code> with your actual project path):</p>

            <p class="doc-text" style="margin-top: 10px;"><strong>A. Laravel Scheduler</strong> (Runs daily <code>coupons:expire</code> &amp; <code>invoices:check-overdue</code>):</p>
            <div class="code-box">* * * * * /usr/local/bin/php /home/USER/public_html/artisan schedule:run >> /dev/null 2>&1</div>

            <p class="doc-text" style="margin-top: 14px;"><strong>B. Queue Worker</strong> (Processes background Email &amp; SMS jobs — Order Confirmation, Status Updates, Reseller Credentials, Password Reset):</p>
            <div class="code-box">* * * * * /usr/local/bin/php /home/USER/public_html/artisan queue:work --stop-when-empty >> /dev/null 2>&1</div>
        </div>
    </div>
@endsection
