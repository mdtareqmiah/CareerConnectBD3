<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_contains_key_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('How it works');
        $response->assertSee('Create / Edit Resume');
        $response->assertSee('CareerConnect BD');
    }
}
