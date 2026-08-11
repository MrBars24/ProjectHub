<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a test user and authenticate them via Laravel Passport
        $this->user = User::factory()->create();
        Passport::actingAs($this->user);
    }

    public function test_can_search_projects_by_name_or_client()
    {
        Project::factory()->create(['project_name' => 'Alpha Software', 'client_name' => 'Acme Corp']);
        Project::factory()->create(['project_name' => 'Beta App', 'client_name' => 'Globex Inc']);

        $response = $this->getJson('/api/projects?search=Acme');

        $response->assertStatus(200)
                 ->assertJsonFragment(['project_name' => 'Alpha Software'])
                 ->assertJsonMissing(['project_name' => 'Beta App']);
    }
}
