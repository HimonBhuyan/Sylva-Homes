<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowroomTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_all_blade_sections_and_assets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SYLVA HOME');
        $response->assertSee('Italian Full-Body 10.5×5.5 ft Slab');
        $response->assertSee('Tile &amp; Slab Area Calculator', false);
        $response->assertSee('BAIC Expo Guwahati');
        $response->assertSee('@sylvahomehtms.dibrugarh');
        $response->assertSee('Chiring Chapori Flagship');
        $response->assertSee('South Amolapatty Branch');
        $response->assertSee('css/sylva.css');
        $response->assertSee('js/sylva.js');
        $response->assertSee('assets/hero-showroom.jpg');
    }

    public function test_all_navbar_pages_render_successfully(): void
    {
        $this->get('/collections')
            ->assertStatus(200)
            ->assertSee('Architectural surfaces &amp; timber divisions.', false);

        $this->get('/explorer?category=marble')
            ->assertStatus(200)
            ->assertSee('Flip cards to inspect specs &amp; build your shortlist.', false);

        $this->get('/calculator')
            ->assertStatus(200)
            ->assertSee('Tile &amp; Slab Area Estimator.', false)
            ->assertSee('Format &amp; Installation Guide', false);

        $this->get('/instagram')
            ->assertStatus(200)
            ->assertSee('Inside @sylvahomehtms.dibrugarh.')
            ->assertSee('Exhibiting at BAIC Expo Guwahati 2026');

        $this->get('/showrooms')
            ->assertStatus(200)
            ->assertSee('Visit our two Dibrugarh showrooms.')
            ->assertSee('Chiring Chapori Flagship')
            ->assertSee('South Amolapatty Branch');
    }

    public function test_consultation_submission_validates_and_persists(): void
    {
        $invalid = $this->postJson('/consultation', []);
        $invalid->assertStatus(422);

        $valid = $this->postJson('/consultation', [
            'name' => 'Anirban Baruah',
            'phone' => '+91 98640 12345',
            'branch' => 'chiring',
            'scope' => '10.5x5.5 ft Slabs & Spanish Tiles',
            'notes' => '3BHK near Graham Bazar',
        ]);

        $valid->assertStatus(200)
            ->assertJson(['ok' => true])
            ->assertJsonStructure(['ok', 'reference']);

        $this->assertDatabaseHas('consultations', [
            'name' => 'Anirban Baruah',
            'branch' => 'chiring',
        ]);
    }
}
