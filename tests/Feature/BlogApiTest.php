<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Post;
use App\Models\Tag;
use Laravel\Passport\Passport;


class BlogApiTest extends TestCase
{
         use RefreshDatabase;
            /**
             * A basic feature test example.
             */


    /** @test */
        public function user_can_register()
        {
            $payload = [
                'name' => 'Test User',
                'email' => 'testuser@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
            ];

            $response = $this->postJson('/api/register', $payload);
            
            $response->assertStatus(200)
                     ->assertJsonStructure([
                         'status',
                         'message',
                         'data' => ['id', 'name', 'email',  'created_at', 'updated_at'],
                     ]);
            
            $this->assertDatabaseHas('users', ['email' => 'testuser@example.com']);
            
        }


}
