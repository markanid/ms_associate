<?php

namespace Tests\Feature;

use App\Models\Admin\Service;
use App\Models\Admin\Slider;
use App\Models\Admin\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->admin = User::factory()->admin()->create();
    }

    public function test_all_requested_admin_pages_render(): void
    {
        $this->actingAs($this->admin);

        foreach ([
            'admin.dashboard', 'admin.banners.index', 'admin.banners.create',
            'admin.about.edit', 'admin.services.index', 'admin.services.create',
            'admin.team.index', 'admin.team.create', 'admin.contact.edit',
        ] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_manage_a_banner_with_a_safe_image_upload(): void
    {
        $this->actingAs($this->admin)->post(route('admin.banners.store'), [
            'header' => 'Trusted Business Support',
            'description' => 'A banner description for the website.',
            'image' => UploadedFile::fake()->image('banner.jpg', 1200, 600),
        ])->assertRedirect(route('admin.banners.index'));

        $banner = Slider::firstOrFail();
        $oldImage = $banner->slider;
        Storage::disk('public')->assertExists('banners/'.$banner->slider);
        $this->assertStringEndsWith('.webp', $banner->slider);

        $this->actingAs($this->admin)->get(route('admin.banners.edit', $banner))->assertOk();
        $this->actingAs($this->admin)->put(route('admin.banners.update', $banner), [
            'header' => 'Updated Business Support',
            'description' => 'The updated banner description.',
            'image' => UploadedFile::fake()->image('updated-banner.png', 1200, 600),
        ])->assertRedirect(route('admin.banners.index'));

        $banner->refresh();
        $this->assertSame('Updated Business Support', $banner->header);
        $this->assertNotSame($oldImage, $banner->slider);
        $this->assertStringEndsWith('.webp', $banner->slider);
        Storage::disk('public')->assertMissing('banners/'.$oldImage);
        Storage::disk('public')->assertExists('banners/'.$banner->slider);

        $this->actingAs($this->admin)->delete(route('admin.banners.destroy', $banner))
            ->assertRedirect(route('admin.banners.index'));
        Storage::disk('public')->assertMissing('banners/'.$banner->slider);
    }

    public function test_admin_can_update_about_service_team_and_contact_content(): void
    {
        $this->actingAs($this->admin)->put(route('admin.about.update'), [
            'welcome' => 'Welcome to MS Associates',
            'glimbse' => 'A concise company overview.',
            'our_journey' => 'Our journey began with a commitment to service.',
            'vision' => 'To become the trusted business partner.',
            'mission' => 'To deliver accurate and reliable support.',
            'health_safety' => 'We maintain a safe workplace.',
        ])->assertRedirect(route('admin.about.edit'));
        $this->assertDatabaseHas('abouts', ['welcome' => 'Welcome to MS Associates']);

        $this->actingAs($this->admin)->post(route('admin.services.store'), [
            'name' => 'Tax Consulting',
            'description' => 'Professional tax consulting and compliance support.',
            'featured' => '1',
            'keyword' => 'tax, compliance',
            'image_alt_tag' => 'Tax consultant at work',
            'image' => UploadedFile::fake()->image('service.jpg', 800, 600),
        ])->assertRedirect(route('admin.services.index'));
        $service = Service::firstOrFail();
        $this->assertTrue($service->featured);
        $this->assertSame('tax-consulting', $service->slug);
        $this->assertStringEndsWith('.webp', $service->image);
        $serviceImage = $service->image;
        $this->actingAs($this->admin)->get(route('admin.services.edit', $service))->assertOk();
        $this->actingAs($this->admin)->put(route('admin.services.update', $service), [
            'name' => 'Tax Advisory',
            'description' => 'Updated professional tax consulting support.',
            'keyword' => 'tax, advisory',
            'image_alt_tag' => 'Tax advisory meeting',
        ])->assertRedirect(route('admin.services.index'));
        $service->refresh();
        $this->assertSame('tax-advisory', $service->slug);
        $this->assertSame($serviceImage, $service->image);
        Storage::disk('public')->assertExists('services/'.$serviceImage);

        $this->actingAs($this->admin)->post(route('admin.team.store'), [
            'name' => 'Aisha Khan',
            'designation' => 'Senior Consultant',
            'linkedin' => 'https://www.linkedin.com/in/aisha-khan',
            'image' => UploadedFile::fake()->image('member.jpg', 600, 600),
        ])->assertRedirect(route('admin.team.index'));
        $member = Team::firstOrFail();
        $this->assertSame('aisha-khan', $member->slug);
        $this->assertStringEndsWith('.webp', $member->image);
        $memberImage = $member->image;
        $this->actingAs($this->admin)->get(route('admin.team.edit', $member))->assertOk();
        $this->actingAs($this->admin)->put(route('admin.team.update', $member), [
            'name' => 'Aisha Rahman',
            'designation' => 'Principal Consultant',
            'linkedin' => 'https://www.linkedin.com/in/aisha-rahman',
        ])->assertRedirect(route('admin.team.index'));
        $member->refresh();
        $this->assertSame('aisha-rahman', $member->slug);
        $this->assertSame($memberImage, $member->image);
        Storage::disk('public')->assertExists('teams/'.$memberImage);

        $this->actingAs($this->admin)->put(route('admin.contact.update'), [
            'phones' => ['+966 50 123 4567'],
            'emails' => ['info@example.test'],
            'address' => 'Riyadh, Saudi Arabia',
            'location' => 'https://www.google.com/maps/embed?pb=test',
            'linkedin' => 'https://www.linkedin.com/company/example',
        ])->assertRedirect(route('admin.contact.edit'));
        $this->assertDatabaseHas('contacts', ['address' => 'Riyadh, Saudi Arabia']);
    }
}
