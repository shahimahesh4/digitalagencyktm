<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_uses_safe_default_content_and_hides_empty_team_section(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('About Digital Agency KTM')
            ->assertSee('Digital Agency KTM is a results-driven digital marketing agency in Kathmandu, Nepal, offering website development, SEO, social media marketing, branding and online advertising.')
            ->assertSee('Our team combines creativity, industry knowledge and data-driven strategies')
            ->assertSee('Make digital work more useful.')
            ->assertSee('Capability that grows with you.')
            ->assertDontSee('The people behind the work.');
    }

    public function test_about_page_uses_editable_settings(): void
    {
        SiteSetting::factory()->create(['key' => 'about_intro', 'value' => 'Editable company introduction.']);
        SiteSetting::factory()->create(['key' => 'mission', 'value' => 'Editable mission statement.']);
        SiteSetting::factory()->create(['key' => 'vision', 'value' => 'Editable vision statement.']);

        $this->get(route('about'))
            ->assertSee('Editable company introduction.')
            ->assertSee('Editable mission statement.')
            ->assertSee('Editable vision statement.');
    }

    public function test_about_page_does_not_display_team_members(): void
    {
        TeamMember::factory()->create(['name' => 'Published Member', 'status' => 'published']);
        TeamMember::factory()->create(['name' => 'Draft Member', 'status' => 'draft']);

        $this->get(route('about'))
            ->assertOk()
            ->assertDontSee('The people behind the work.')
            ->assertDontSee('Published Member')
            ->assertDontSee('Draft Member');
    }
}
