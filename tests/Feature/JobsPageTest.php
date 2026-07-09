<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobsPageTest extends TestCase
{
    use RefreshDatabase;
    public function test_jobs_page_is_accessible(): void
    {
        $response = $this->get('/jobs');

        $response->assertStatus(200);
        $response->assertSee('Explore opportunities');
    }
}
