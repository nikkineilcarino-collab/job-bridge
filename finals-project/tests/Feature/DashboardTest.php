<?php

namespace Tests\Feature;

use App\Models\Applicant;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_admin_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'bio' => 'Seasoned engineer ready to build JobBridge.',
        ]);

        $applicant = Applicant::factory()->create([
            'user_id' => $user->id,
            'resume_path' => 'resumes/sample.pdf',
        ]);

        $skill = Skill::factory()->create(['name' => 'Laravel']);
        $applicant->skills()->attach($skill->id, ['proficiency' => 'advanced']);

        $this->actingAs($user);

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_non_admin_users_cannot_visit_the_dashboard()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->get(route('admin.dashboard'))->assertForbidden();
    }
}
