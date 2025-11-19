<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ProfilePhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function user_can_upload_profile_photo()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Storage::fake('public');

        $response = $this->json('POST', '/profile/photo', [
            'photo' => UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100),
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Profile photo updated successfully.'
            ]);

        // Assert the file was stored
        $this->assertNotNull($user->fresh()->profile_photo_path);
        Storage::disk('public')->assertExists($user->fresh()->profile_photo_path);
    }

    /** @test */
    public function profile_photo_must_be_an_image()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Storage::fake('public');

        $response = $this->json('POST', '/profile/photo', [
            'photo' => UploadedFile::fake()->create('document.pdf', 1000),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['photo']);
    }

    /** @test */
    public function profile_photo_must_not_be_larger_than_2mb()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Storage::fake('public');

        $response = $this->json('POST', '/profile/photo', [
            'photo' => UploadedFile::fake()->image('large.jpg')->size(3000),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['photo']);
    }

    /** @test */
    public function old_photo_is_deleted_when_new_one_is_uploaded()
    {
        $user = User::factory()->create([
            'profile_photo_path' => 'profile-photos/old.jpg',
            'email_verified_at' => now(), // Ensure email is verified
            'active' => true, // Ensure user is active
        ]);
        
        Storage::fake('public');
        
        // Create a fake old photo
        Storage::disk('public')->put('profile-photos/old.jpg', 'dummy');
        
        $this->actingAs($user);

        $response = $this->json('POST', '/profile/photo', [
            'photo' => UploadedFile::fake()->image('new.jpg', 200, 200),
        ]);

        // Debug the response if needed
        if ($response->status() !== 200) {
            echo $response->getContent();
        }

        // Assert the response was successful
        $response->assertStatus(200);
        
        // Refresh user data
        $user->refresh();
        
        // Assert old file was deleted
        Storage::disk('public')->assertMissing('profile-photos/old.jpg');
        
        // Assert new file exists and is different from the old one
        $this->assertNotNull($user->profile_photo_path);
        $this->assertNotEquals('profile-photos/old.jpg', $user->profile_photo_path);
        Storage::disk('public')->assertExists($user->profile_photo_path);
    }

    /** @test */
    public function rate_limiting_works_for_profile_photo_uploads()
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'active' => true,
        ]);
        $this->actingAs($user);

        Storage::fake('public');
        
        // Clear any existing rate limiter
        $key = 'profile-photo-upload:' . $user->id;
        \Illuminate\Support\Facades\RateLimiter::clear($key);

        // Hit the endpoint multiple times
        $responses = [];
        for ($i = 0; $i < 6; $i++) {
            $response = $this->json('POST', '/profile/photo', [
                'photo' => UploadedFile::fake()->image("photo{$i}.jpg", 200, 200),
            ]);
            
            $responses[] = $response->status();
            
            // Only assert on the first 5 requests
            if ($i < 5) {
                $response->assertStatus(200);
            }
        }

        // Debug responses
        if (end($responses) !== 429) {
            echo "Expected status 429 but got: " . end($responses) . "\n";
            echo "All responses: " . json_encode($responses) . "\n";
        }

        // Should be rate limited on the 6th attempt
        $this->assertEquals(429, end($responses));
    }
}
