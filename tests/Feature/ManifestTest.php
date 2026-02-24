<?php

namespace Tests\Feature;

use Tests\TestCase;

class ManifestTest extends TestCase
{
    public function test_manifest_returns_valid_json(): void
    {
        $response = $this->get(route('manifest'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/manifest+json');
        $data = $response->json();
        $this->assertNotEmpty($data['name']);
        $this->assertNotEmpty($data['short_name']);
        $this->assertArrayHasKey('icons', $data);
        $this->assertCount(2, $data['icons']);
        $this->assertSame('#2596be', $data['theme_color']);
    }
}
