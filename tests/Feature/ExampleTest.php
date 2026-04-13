<?php

namespace Tests\Feature;

use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Root route should redirect to public recipe index.
     */
    public function test_root_route_redirects_to_recipe_index(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('recipes.index'));
    }

    public function test_public_routes_are_accessible_when_logged_out(): void
    {
        $recipe = Recipe::create([
            'name' => 'Public Recipe',
            'description' => 'Public recipe description',
            'ingredients' => 'Ingredient A, Ingredient B',
            'instructions' => 'Mix and serve',
        ]);

        $this->get(route('recipes.index'))->assertOk();
        $this->get(route('recipes.show', $recipe))->assertOk();
    }

    public function test_protected_routes_are_blocked_when_logged_out_and_allowed_when_logged_in(): void
    {
        $recipe = Recipe::create([
            'name' => 'Private Recipe',
            'description' => 'Private recipe description',
            'ingredients' => 'Ingredient C, Ingredient D',
            'instructions' => 'Cook and plate',
        ]);

        $this->get(route('recipes.create'))
            ->assertRedirect(route('recipes.index'));

        $this->get(route('recipes.edit', $recipe))
            ->assertRedirect(route('recipes.index'));

        $this->withSession(['logged_in' => true])
            ->get(route('recipes.create'))
            ->assertOk();

        $this->withSession(['logged_in' => true])
            ->get(route('recipes.edit', $recipe))
            ->assertOk();
    }
}
