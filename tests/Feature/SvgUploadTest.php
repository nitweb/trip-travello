<?php

namespace Tests\Feature;

use App\Models\Airlines;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Laravel 12+ no longer lets the `image` rule accept SVG unless `image:allow_svg`
 * is used. The airline logo upload has a dedicated SVG branch, so it must keep working.
 */
class SvgUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        foreach (Airlines::pluck('airline_logo') as $path) {
            if ($path && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }

        parent::tearDown();
    }

    public function test_admin_can_upload_an_svg_airline_logo(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'secret-pass-1',
            'role' => 'admin',
        ]);

        $svg = UploadedFile::fake()->createWithContent(
            'logo.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><rect width="10" height="10"/></svg>'
        );

        $this->actingAs($admin, 'admin')
            ->post(route('admin.airlines.store'), [
                'airline_name' => 'Test Air',
                'airline_description' => 'A test airline',
                'airline_logo' => $svg,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.airlines.list'));

        $airline = Airlines::where('airline_name', 'Test Air')->first();

        $this->assertNotNull($airline);
        $this->assertStringEndsWith('.svg', $airline->airline_logo);
        $this->assertFileExists(public_path($airline->airline_logo));
    }
}
