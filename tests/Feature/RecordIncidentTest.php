<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Automated checks for the "Record Incident" use case.
 * Run with:  php artisan test
 */
class RecordIncidentTest extends TestCase
{
    use RefreshDatabase;

    private function staff(): User
    {
        return User::create([
            'name' => 'Test Staff', 'email' => 'staff@test.local', 'role' => 'staff', 'password' => 'password',
        ]);
    }

    private function validData(array $overrides = []): array
    {
        $category = Category::firstOrCreate(['name' => 'Phishing']);

        return array_merge([
            'title' => 'Suspicious email received',
            'category_id' => $category->id,
            'severity' => 'Medium',
            'status' => 'Open',
            'affected_asset' => 'Staff email',
            'date_detected' => now()->toDateString(),
            'description' => 'User reported a fake login page link.',
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/incidents/create')->assertRedirect('/login');
    }

    public function test_staff_can_record_incident_with_valid_data(): void
    {
        $this->actingAs($this->staff())
            ->post('/incidents', $this->validData())
            ->assertRedirect();

        $incident = Incident::first();
        $this->assertNotNull($incident);
        $this->assertMatchesRegularExpression('/^INC-\d{4}-\d{4}$/', $incident->reference_no);
    }

    public function test_title_longer_than_150_characters_is_rejected(): void
    {
        $this->actingAs($this->staff())
            ->post('/incidents', $this->validData(['title' => str_repeat('a', 151)]))
            ->assertSessionHasErrors('title');

        $this->assertSame(0, Incident::count());
    }

    public function test_future_date_detected_is_rejected(): void
    {
        $this->actingAs($this->staff())
            ->post('/incidents', $this->validData(['date_detected' => now()->addDay()->toDateString()]))
            ->assertSessionHasErrors('date_detected');
    }

    public function test_staff_cannot_delete_incident(): void
    {
        $user = $this->staff();
        $incident = Incident::create($this->validData(['reported_by' => $user->id]));

        $this->actingAs($user)->delete("/incidents/{$incident->id}")->assertForbidden();
        $this->assertSame(1, Incident::count());
    }
}
