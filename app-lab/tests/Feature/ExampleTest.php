<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_redirects_to_the_default_dashboard(): void
    {
        $this->get('/')->assertRedirect('/dashboard/asisten');
    }
}
