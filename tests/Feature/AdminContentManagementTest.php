<?php

namespace Tests\Feature;

use App\Models\Admin\About;
use App\Models\Admin\MetaData;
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
            'admin.meta_data.index',
        ] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_activate_and_update_public_meta_data(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.meta_data.update'), [
            'title' => 'MS Associates | Business Support',
            'desciption' => 'Trusted accounting, tax, and business support services.',
            'keyword' => 'accounting, tax, business support',
            'og_image' => UploadedFile::fake()->image('social-card.jpg', 1200, 630),
        ]);

        $response->assertRedirect(route('admin.meta_data.index'));
        $metaData = MetaData::firstOrFail();
        $this->assertStringEndsWith('.webp', $metaData->og_image);
        Storage::disk('public')->assertExists('meta_datas/'.$metaData->og_image);

        About::create([
            'welcome' => 'Welcome',
            'glimbse' => 'About MS Associates',
            'our_journey' => 'Our journey',
            'vision' => 'Our vision',
            'mission' => 'Our mission',
        ]);

        foreach ([
            'users.home' => 'Home',
            'users.aboutus' => 'About Us',
            'users.services' => 'Services',
            'users.contactus' => 'Contact Us',
        ] as $route => $suffix) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee("<title>MS Associates | $suffix</title>", false)
                ->assertSee('<link rel="canonical" href="'.route($route).'">', false)
                ->assertSee(asset('storage/meta_datas/'.$metaData->og_image), false);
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

        $this->actingAs($this->admin)->post(route('admin.banners.store'), [
            'header' => 'Accounting That Moves With You',
            'description' => 'Responsive accounting support for every stage of business growth.',
            'image' => UploadedFile::fake()->image('second-banner.jpg', 1200, 600),
        ])->assertRedirect(route('admin.banners.index'));

        $secondBanner = Slider::query()->latest('id')->firstOrFail();
        About::create([
            'welcome' => 'Welcome to MS Associates',
            'glimbse' => 'Professional business support services.',
        ]);

        $this->get(route('users.home'))
            ->assertOk()
            ->assertSee('data-banner-slide="0"', false)
            ->assertSee('data-banner-slide="1"', false)
            ->assertSee($banner->header)
            ->assertSee($banner->description)
            ->assertSee($secondBanner->header)
            ->assertSee($secondBanner->description);

        $this->actingAs($this->admin)->get(route('admin.banners.index'))
            ->assertOk()
            ->assertSee(route('admin.banners.show', $banner), false);
        $this->actingAs($this->admin)->get(route('admin.banners.show', $banner))
            ->assertOk()
            ->assertSee($banner->header);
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
        $this->get(route('users.servicedetails', ['slug' => $service->slug]))
            ->assertOk()
            ->assertSee('<title>MS Associates | Tax Consulting</title>', false)
            ->assertSee('<meta name="description" content="Professional tax consulting and compliance support.">', false)
            ->assertSee(asset('storage/services/'.$service->image), false);
        $this->actingAs($this->admin)->get(route('admin.services.index'))
            ->assertOk()
            ->assertSee(route('admin.services.show', $service), false);
        $this->actingAs($this->admin)->get(route('admin.services.show', $service))
            ->assertOk()
            ->assertSee($service->name);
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
