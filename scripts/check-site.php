<?php

/*
 * Site checks run by CI and before every push: the VERSION files agree, every full HTML page under public/
 * declares a language and a title, the sitemap is valid XML, and the robots file and branded 404 page exist.
 * Contact-route checks render PHP pages for both states of the MyAPES email switch without changing the
 * default OFF configuration.
 *
 * Usage: php scripts/check-site.php
 */

$root = dirname(__DIR__);
$public = $root.'/public';
$problems = [];

$version = trim((string) @file_get_contents($root.'/VERSION'));
$publicVersion = trim((string) @file_get_contents($public.'/VERSION'));
if ($version === '' || $version !== $publicVersion) {
    $problems[] = sprintf('VERSION (%s) and public/VERSION (%s) must match.', $version, $publicVersion);
}

foreach (['robots.txt', '404.html', 'sitemap.xml'] as $required) {
    if (! is_file($public.'/'.$required)) {
        $problems[] = "public/$required is missing.";
    }
}

$sitemapXml = '';
if (is_file($public.'/sitemap.xml')) {
    $sitemapXml = (string) file_get_contents($public.'/sitemap.xml');
    libxml_use_internal_errors(true);
    if (simplexml_load_file($public.'/sitemap.xml') === false) {
        $problems[] = 'public/sitemap.xml is not valid XML: '.trim((string) (libxml_get_errors()[0]->message ?? 'unknown error'));
    }
    if (! str_contains($sitemapXml, 'https://www.apes.org.uk/contact/')) {
        $problems[] = 'public/sitemap.xml must list /contact/.';
    }
    if (str_contains($sitemapXml, '/contact-centre/')) {
        $problems[] = 'public/sitemap.xml must not list /contact-centre/.';
    }
}

$pages = 0;
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($public, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    if (! $file->isFile() || strtolower($file->getExtension()) !== 'html') {
        continue;
    }
    $html = (string) file_get_contents($file->getPathname());
    if (! preg_match('/<html[\s>]/i', $html)) {
        continue;
    }
    $pages++;
    $relative = 'public/'.ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($public))), '/');
    if (! preg_match('/<html[^>]*\slang=["\'][a-z]{2}/i', $html)) {
        $problems[] = "$relative: the <html> element has no lang attribute.";
    }
    if (! preg_match('/<title>\s*\S[^<]*<\/title>/i', $html)) {
        $problems[] = "$relative: no <title>.";
    }
}

require_once $public.'/includes/site-data.php';

$siteDataSource = (string) file_get_contents($public.'/includes/site-data.php');
if (! preg_match('/const APES_MYAPES_CONTACT_EMAIL_ENABLED = false;/', $siteDataSource)) {
    $problems[] = 'The MyAPES contact email switch must default to OFF.';
}

function apes_check_render(string $route, string $switch): string
{
    $script = dirname(__DIR__).'/scripts/render-route.php';
    $command = escapeshellarg(PHP_BINARY).' '.escapeshellarg($script).' '.escapeshellarg($route);
    $descriptor = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];
    $env = $_ENV;
    foreach ($_SERVER as $key => $value) {
        if (is_string($value)) {
            $env[$key] = $value;
        }
    }
    $env['APES_MYAPES_CONTACT_EMAIL_ENABLED'] = $switch;
    $process = proc_open($command, $descriptor, $pipes, dirname(__DIR__), $env);
    if (! is_resource($process)) {
        return '';
    }
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]) ?: '';
    $stderr = stream_get_contents($pipes[2]) ?: '';
    fclose($pipes[1]);
    fclose($pipes[2]);
    proc_close($process);

    return $stdout.$stderr;
}

function apes_check_http_status(string $url): int
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 15,
            'ignore_errors' => true,
            'header' => "User-Agent: APES-site-check\r\n",
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);
    $body = @file_get_contents($url, false, $context);
    if ($body === false && empty($http_response_header)) {
        return 0;
    }
    foreach ($http_response_header ?? [] as $header) {
        if (preg_match('/^HTTP\/\S+\s+(\d+)/', $header, $match) === 1) {
            return (int) $match[1];
        }
    }

    return 0;
}

$routes = [];
foreach (apes_site_data()['pages'] as $page) {
    $route = (string) ($page['route'] ?? '');
    if ($route !== '' && $route !== '/contact-centre/') {
        $routes[] = $route;
    }
}
$routes = array_values(array_unique($routes));

$ticketUrl = 'https://myaccount.myapes.me.uk/open-a-ticket';
$ticketStatus = apes_check_http_status($ticketUrl);
if ($ticketStatus !== 200) {
    $problems[] = $ticketUrl.' must return HTTP 200, got '.$ticketStatus.'.';
}

foreach (['0', '1'] as $switch) {
    $rendered = [];
    foreach ($routes as $route) {
        $rendered[$route] = apes_check_render($route, $switch);
        if ($rendered[$route] === '') {
            $problems[] = "Could not render $route with email switch $switch.";
        }
    }

    $contact = $rendered['/contact/'] ?? '';
    if (! str_contains($contact, 'Open a ticket | MyAPES Account') || ! str_contains($contact, $ticketUrl)) {
        $problems[] = "/contact/ must contain the Open a ticket | MyAPES Account link with email switch $switch.";
    }
    foreach (['01744 374 015', '0300 302 0227', '0300 302 0228'] as $phone) {
        if (! str_contains($contact, $phone)) {
            $problems[] = "/contact/ must keep $phone with email switch $switch.";
        }
    }

    $services247 = $rendered['/24-7-services/'] ?? '';
    foreach (['Open contact centre', 'Discord community support.', 'WhatsApp for urgent shelter and rescue updates.'] as $retained) {
        if (! str_contains($services247, $retained)) {
            $problems[] = "/24-7-services/ must retain '$retained'.";
        }
    }

    foreach ($rendered as $route => $html) {
        $history = $route === '/change-log-hub/';
        $retained247 = $route === '/24-7-services/';
        if (! $history && ! $retained247) {
            if (str_contains($html, 'info@apes.org.uk') || str_contains($html, 'mailto:info@')) {
                $problems[] = "$route still shows info@ with email switch $switch.";
            }
            if (str_contains($html, 'legal@apes.org.uk')) {
                $problems[] = "$route still shows legal@ with email switch $switch.";
            }
        }

        $hasMyapesEmail = str_contains($html, 'apes@myapes.me.uk') || str_contains($html, 'mailto:apes@myapes.me.uk');
        if ($switch === '0' && $hasMyapesEmail) {
            $problems[] = "$route shows apes@ while the email switch is OFF.";
        }
        if ($switch === '1') {
            if ($route === '/contact/' && ! $hasMyapesEmail) {
                $problems[] = '/contact/ must show apes@ beside the form and in the noscript fallback when the email switch is ON.';
            }
            if ($route === '/contact/' && ! str_contains($html, 'mailto:apes@myapes.me.uk')) {
                $problems[] = '/contact/ must include the apes@ mailto link when the email switch is ON.';
            }
            if ($route !== '/contact/' && $hasMyapesEmail) {
                $problems[] = "$route shows apes@ while only /contact/ may show it.";
            }
        }
    }
}

$switchAfter = (string) file_get_contents($public.'/includes/site-data.php');
if (! preg_match('/const APES_MYAPES_CONTACT_EMAIL_ENABLED = false;/', $switchAfter)) {
    $problems[] = 'Running the checks must leave the email switch default OFF.';
}

foreach (['403.html', '404.html', '500.html'] as $errorPage) {
    $html = (string) @file_get_contents($public.'/'.$errorPage);
    if (str_contains($html, 'info@apes.org.uk') || str_contains($html, 'legal@apes.org.uk') || str_contains($html, 'mailto:')) {
        $problems[] = "public/$errorPage still shows a removed email contact route.";
    }
    if (! str_contains($html, '01744 374 015')) {
        $problems[] = "public/$errorPage must keep 01744 374 015.";
    }
}

if ($problems !== []) {
    fwrite(STDERR, "Site checks failed:\n - ".implode("\n - ", $problems)."\n");
    exit(1);
}

printf("Site checks passed: VERSION %s, %d pages.\n", $version, $pages);
