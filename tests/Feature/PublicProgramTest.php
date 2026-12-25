<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProgramTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_program_links_and_pages(): void
    {
        $talks = route('program.nak-badung-creative-talks');
        $go = route('program.go-ekraf');

        foreach (['home', 'program.index'] as $route) {
            $this->get(route($route))->assertOk()->assertSee($talks)->assertSee($go);
        }
        $this->get($talks)->assertOk()->assertSee('<h1>Nak Badung Creative Talks</h1>', false);
        $this->get($go)->assertOk()->assertSee('id="go-bisnis"', false);
    }
}
