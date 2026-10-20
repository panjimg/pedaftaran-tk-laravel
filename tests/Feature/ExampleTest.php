<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_homepage_displays_the_public_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tempat kecil bertumbuh');
    }
}
