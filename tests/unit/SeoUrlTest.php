<?php

use PHPUnit\Framework\TestCase;

class SeoUrlTest extends TestCase
{
    protected function setUp(): void
    {
        $_SERVER['HTTP_HOST'] = 'trendingtekno.my.id';
        $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
        unset($_SERVER['HTTPS']);
    }

    public function test_canonical_url_is_absolute_https_and_honours_base_path(): void
    {
        $url = canonical_url('post/contoh-artikel');
        $this->assertStringStartsWith('https://trendingtekno.my.id', $url);
        $this->assertStringEndsWith('/post/contoh-artikel', $url);
        $basePath = rtrim(parse_url(BASE_URL, PHP_URL_PATH) ?? '', '/');
        if ($basePath !== '') {
            $this->assertStringContainsString($basePath . '/post/', $url);
        }
    }

    public function test_absolute_asset_url(): void
    {
        $this->assertSame('', absolute_asset_url(null));
        $this->assertSame('https://cdn.example.com/a.jpg', absolute_asset_url('https://cdn.example.com/a.jpg'));
        $this->assertStringEndsWith('/storage/uploads/a.jpg', absolute_asset_url('storage/uploads/a.jpg'));
    }

    public function test_host_header_poisoning_is_rejected(): void
    {
        $_SERVER['HTTP_HOST'] = 'evil.example.com" onclick="x';
        $this->assertStringStartsWith('https://localhost', site_base_url());
    }
}
