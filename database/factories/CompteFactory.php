<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Compte>
 */
class CompteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
       public function definition(): array
    {
        return [
            'id'=>Str::uuid(),
            'type' => $this->faker->randomElement(['cheque', 'epargne']),
            'devise' => 'FCFA',
            'statut' => 'actif',
            'motifBlocage' => null,
            'version' => 1,
            'numeroCompte'=>$this->faker->unique()->numerify('CPT-###')
        ];
    }

}
