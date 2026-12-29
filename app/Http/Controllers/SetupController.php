<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Output\BufferedOutput;

/**
 * Runs the one-time deployment commands from the browser, for hosting without SSH (cPanel).
 *
 *   /run-setup?token=SETUP_TOKEN            first install: key, migrate, storage link, assets, admin, caches
 *   /run-setup?token=SETUP_TOKEN&task=update  later updates: migrate + rebuild caches
 *   /run-setup?token=SETUP_TOKEN&task=diagnose  read-only report: images, links, document root, HTTPS
 *
 * Safety: needs SETUP_TOKEN (20+ chars) in .env; otherwise answers 404 like any unknown URL.
 * The first-install task locks itself (storage/app/setup.lock) after it succeeds.
 */
class SetupController extends Controller
{
    private array $log = [];

    private function tokenFromEnvFile(): string
    {
        $file = base_path('.env');
        if (!is_readable($file)) return '';
        if (preg_match('/^\s*SETUP_TOKEN\s*=\s*(.*?)\s*$/m', (string) file_get_contents($file), $m)) {
            return trim($m[1], " \t\"'");
        }
        return '';
    }
    private bool $failed = false;

    public function __invoke(Request $request)
    {
        $given = (string) $request->query('token', '');
        // The config cache keeps the token from the day it was built, so also read the current .env file directly.
        $tokens = array_values(array_filter([(string) config('app.setup.token'), $this->tokenFromEnvFile()], fn ($t) => strlen($t) >= 20));
        $ok = false;
        foreach ($tokens as $t) { if (hash_equals($t, $given)) $ok = true; }

        if (!$ok) {
            if ($tokens) usleep(800000); // slow down guessing
            abort(404);
        }

        $task = $request->query('task', 'install');
        $lock = storage_path('app/setup.lock');

        if ($task === 'diagnose') {
            return $this->diagnose($request);
        }

        if ($task === 'install' && file_exists($lock)) {
            return $this->page('Setup already done', [['ok', 'Setup was completed earlier.', 'To run the first-install steps again delete storage/app/setup.lock. To apply an update add &task=update to the URL.']], false);
        }

        @set_time_limit(300);

        if (!$this->preflight()) {
            return $this->page('Fix these problems first', $this->log, true);
        }

        if ($task === 'update') {
            $this->artisan('migrate', ['--force' => true], 'Database migrations');
            $this->artisan('storage:link', ['--force' => true], 'Storage link', true);
            $this->artisan('filament:assets', [], 'Admin panel assets', true);
            $this->caches();
            return $this->page($this->failed ? 'Update finished with errors' : 'Update complete', $this->log, $this->failed);
        }

        // ---- first install ----
        if (!(string) config('app.key')) {
            $this->artisan('key:generate', ['--force' => true], 'Generate APP_KEY');
        } else {
            $this->add('ok', 'APP_KEY', 'Already set.');
        }
        $this->artisan('migrate', ['--force' => true], 'Database migrations');
        $this->artisan('storage:link', ['--force' => true], 'Storage link (uploaded images; if this warns, images are still served by the built-in fallback)', true);
        $this->artisan('filament:assets', [], 'Admin panel assets', true);

        if (config('app.setup.seed_demo')) {
            $this->artisan('db:seed', ['--class' => 'SiteContentSeeder', '--force' => true], 'Demo content');
        }

        $email = (string) config('app.setup.admin_email');
        $pass = (string) config('app.setup.admin_password');
        if ($email !== '' && $pass !== '') {
            $this->artisan('app:create-admin', ['email' => $email, 'password' => $pass, '--name' => (string) config('app.setup.admin_name')], 'Admin user ('.$email.')');
        } else {
            $this->add('warn', 'Admin user', 'Skipped: set ADMIN_EMAIL and ADMIN_PASSWORD in .env and run again after deleting storage/app/setup.lock (or create one with: php artisan app:create-admin).');
        }

        $this->caches();

        if (!$this->failed) {
            @file_put_contents($lock, 'completed '.date('c'));
        }
        return $this->page($this->failed ? 'Setup finished with errors' : 'Setup complete', $this->log, $this->failed, !$this->failed);
    }

    /** Read-only report that explains why images/links may not load on this server. */
    private function diagnose(Request $request)
    {
        $link = public_path('storage');
        $target = storage_path('app/public');

        // public/storage
        if (is_link($link)) {
            $dest = @readlink($link);
            $ok = $dest && realpath($link) && realpath($link) === realpath($target);
            $this->add($ok ? 'ok' : 'fail', 'public/storage link', $ok ? 'Symlink is correct.' : 'Symlink points to '.($dest ?: '?').' which is not storage/app/public. Delete public/storage and reload this page; the fallback route will serve images meanwhile.');
        } elseif (is_dir($link)) {
            $this->add('warn', 'public/storage', 'A real folder exists instead of a link. Uploaded images only show if their files are copied into it. Delete the folder so the fallback route can serve storage/app/public directly.');
        } else {
            $this->add('warn', 'public/storage link', 'Missing (common on shared hosting). Not a problem: the built-in fallback route serves /storage/... images from storage/app/public.');
        }

        // uploaded files
        $files = is_dir($target) ? @iterator_to_array(new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($target, \FilesystemIterator::SKIP_DOTS))) : [];
        $files = array_values(array_filter($files, fn ($f) => $f->isFile() && $f->getFilename() !== '.gitignore'));
        if ($files) {
            $sample = str_replace('\\', '/', substr($files[0]->getPathname(), strlen($target) + 1));
            $this->add('ok', 'Uploaded files', count($files).' file(s) in storage/app/public. Test one in your browser: '.url('storage/'.$sample));
        } else {
            $this->add('warn', 'Uploaded files', 'storage/app/public is empty. Images uploaded in the admin will appear here. If you uploaded images locally, they were not part of the zip: upload them again in the admin, or copy your local storage/app/public folder to the server.');
        }

        // built-in images
        $this->add(is_file(public_path('images/nx-logo.png')) ? 'ok' : 'fail', 'Built-in images', is_file(public_path('images/nx-logo.png')) ? 'public/images/nx-logo.png is present: '.url('images/nx-logo.png') : 'public/images/ is missing. Re-upload the zip contents.');

        // address / scheme
        $appUrl = (string) config('app.url');
        $root = $request->root();
        $this->add('ok', 'Address the app sees', 'Request: '.$root.' | APP_URL: '.($appUrl ?: '(empty)').' | secure: '.($request->isSecure() ? 'yes' : 'no').' | X-Forwarded-Proto: '.($request->header('X-Forwarded-Proto') ?: '(none)'));
        if ($appUrl === '' || str_contains($appUrl, 'localhost')) {
            $this->add('warn', 'APP_URL', 'APP_URL is empty or "localhost". Set it to your real address, e.g. https://yourdomain.com, then run &task=update.');
        } elseif (parse_url($appUrl, PHP_URL_HOST) !== parse_url($root, PHP_URL_HOST)) {
            $this->add('warn', 'APP_URL host', 'APP_URL ('.$appUrl.') differs from the address you opened ('.$root.'). Images now follow the opened address, but set APP_URL to the real domain.');
        } elseif (str_starts_with($appUrl, 'http://') && $request->isSecure()) {
            $this->add('warn', 'APP_URL scheme', 'Site is opened over https but APP_URL is http://. Change APP_URL to https:// then run &task=update.');
        } else {
            $this->add('ok', 'APP_URL', 'Matches the address you opened.');
        }

        // document root
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
        $pub = realpath(public_path());
        if ($docRoot && $pub && $docRoot !== $pub) {
            $this->add('warn', 'Document root', 'The domain points to '.$docRoot.' not to the public folder. This works through the root .htaccess, but pointing the domain to '.$pub.' is faster and safer.');
        } else {
            $this->add('ok', 'Document root', 'Domain points at the public folder.');
        }

        // symlink support
        $this->add(function_exists('symlink') ? 'ok' : 'warn', 'symlink() function', function_exists('symlink') ? 'Available.' : 'Disabled by the host. Fallback route is used for images.');

        return $this->page('Image & link diagnostics', $this->log, $this->failed);
    }

    private function preflight(): bool
    {
        $ok = true;
        if (version_compare(PHP_VERSION, '8.2.0', '<')) { $this->add('fail', 'PHP version', 'PHP '.PHP_VERSION.' is too old. Choose PHP 8.2+ (8.3 recommended) in cPanel > Select PHP Version.'); $ok = false; }
        else $this->add('ok', 'PHP version', PHP_VERSION);

        $missing = array_values(array_filter(['intl', 'mbstring', 'pdo_mysql', 'zip', 'gd', 'fileinfo', 'curl', 'openssl', 'tokenizer', 'xml', 'ctype', 'json'], fn ($e) => !extension_loaded($e)));
        if ($missing) { $this->add('fail', 'PHP extensions', 'Missing: '.implode(', ', $missing).'. Enable them in cPanel > Select PHP Version > Extensions.'); $ok = false; }
        else $this->add('ok', 'PHP extensions', 'All required extensions are enabled.');

        foreach ([storage_path(), storage_path('framework'), storage_path('logs'), base_path('bootstrap/cache')] as $dir) {
            if (!is_dir($dir) || !is_writable($dir)) { $this->add('fail', 'Folder permissions', $dir.' is not writable. Set it to 775 in File Manager.'); $ok = false; }
        }
        if ($ok) $this->add('ok', 'Folder permissions', 'storage and bootstrap/cache are writable.');

        if (!file_exists(base_path('.env'))) $this->add('warn', '.env file', 'Not found. Copy .env.cpanel.example to .env and fill it in (fine if your host sets these as environment variables).');

        try {
            DB::connection()->getPdo();
            $this->add('ok', 'Database connection', 'Connected to '.config('database.connections.'.config('database.default').'.database'));
        } catch (\Throwable $e) {
            $this->add('fail', 'Database connection', 'Cannot connect: '.$this->safe($e->getMessage()).' Check DB_HOST, DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env.');
            $ok = false;
        }
        return $ok;
    }

    /**
     * Deliberately NO config/route/view/filament caching: on shared hosting they save little and a stale
     * cache after an upload causes 404s and missing settings. Everything is cleared instead.
     */
    private function caches(): void
    {
        $this->artisan('optimize:clear', [], 'Clear caches (config, routes, views)', true);
        $this->artisan('filament:clear-cached-components', [], 'Clear cached admin pages', true);
        foreach (['config.php', 'routes-v7.php', 'events.php'] as $f) {
            $p = base_path('bootstrap/cache/'.$f);
            if (file_exists($p)) @unlink($p);
        }
        $this->add('ok', 'Caches', 'Left uncached on purpose, so uploaded changes take effect immediately.');
    }

    private function artisan(string $command, array $args, string $label, bool $optional = false): void
    {
        try {
            $out = new BufferedOutput();
            $code = Artisan::call($command, $args, $out);
            $text = trim(preg_replace('/\s+/', ' ', strip_tags($out->fetch())));
            if ($code === 0) { $this->add('ok', $label, $this->safe($text) ?: 'Done.'); return; }
            $this->add($optional ? 'warn' : 'fail', $label, $this->safe($text) ?: 'Command failed.');
        } catch (\Throwable $e) {
            $this->add($optional ? 'warn' : 'fail', $label, $this->safe($e->getMessage()));
        }
        if (!$optional) $this->failed = true;
    }

    private function add(string $status, string $label, string $detail = ''): void
    {
        $this->log[] = [$status, $label, $detail];
        if ($status === 'fail') $this->failed = true;
    }

    /** Never echo secrets back into the page. */
    private function safe(string $text): string
    {
        foreach ([config('app.setup.token'), config('app.setup.admin_password'), config('database.connections.mysql.password'), config('app.key')] as $secret) {
            if (is_string($secret) && strlen($secret) > 3) $text = str_replace($secret, '***', $text);
        }
        return mb_substr($text, 0, 400);
    }

    private function page(string $title, array $rows, bool $failed, bool $done = false)
    {
        $html = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.e($title).'</title>'
            .'<style>body{font-family:system-ui,Segoe UI,Arial,sans-serif;background:#f3f6f4;color:#1b2b22;margin:0;padding:32px}.c{max-width:760px;margin:0 auto;background:#fff;border-radius:16px;padding:28px;box-shadow:0 20px 50px -30px rgba(0,42,28,.5)}h1{margin:0 0 4px;font-size:24px;color:'.($failed ? '#b42318' : '#0B8A44').'}'
            .'p.s{margin:0 0 18px;color:#5d7066}.r{display:flex;gap:12px;padding:10px 0;border-top:1px solid #eef1ee}.b{flex:0 0 64px;font-size:12px;font-weight:700;border-radius:20px;padding:3px 0;text-align:center;height:fit-content}'
            .'.ok .b{background:#e8f4ec;color:#0B8A44}.warn .b{background:#fff3e0;color:#b45309}.fail .b{background:#fdecec;color:#b42318}.l{font-weight:600}.d{font-size:13px;color:#5d7066;word-break:break-word}.n{margin-top:18px;background:#fff7ee;border:1px solid #f0e4d4;border-radius:12px;padding:14px;font-size:14px}</style></head><body><div class="c">'
            .'<h1>'.e($title).'</h1><p class="s">NX Organics deployment</p>';
        foreach ($rows as [$st, $label, $detail]) {
            $html .= '<div class="r '.e($st).'"><span class="b">'.strtoupper(e($st)).'</span><div><div class="l">'.e($label).'</div><div class="d">'.e($detail).'</div></div></div>';
        }
        if ($done) {
            $html .= '<div class="n"><b>Important next steps</b><br>1. Remove <code>SETUP_TOKEN</code>, <code>ADMIN_PASSWORD</code> and <code>SEED_DEMO</code> from your <code>.env</code> file (this switches the setup page off).<br>2. Open <a href="/admin">/admin</a> and sign in.<br>3. The setup is now locked. For future updates add SETUP_TOKEN again and use <code>&amp;task=update</code>.</div>';
        } elseif ($failed) {
            $html .= '<div class="n">Fix the red items, then reload this page.</div>';
        }
        $html .= '</div></body></html>';
        return response($html, $failed ? 500 : 200)->header('Cache-Control', 'no-store');
    }
}
