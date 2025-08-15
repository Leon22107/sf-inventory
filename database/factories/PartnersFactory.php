<?php

namespace Database\Factories;

use App\Models\Partner;
use App\Models\partners;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PartnersFactory extends Factory
{
    protected $model = partners::class;

    public function definition()
    {
        return [
            'id' => (string) Str::uuid(),
            'name' => $this->faker->company(),
            'contact' => $this->faker->phoneNumber(),
            'email' => $this->faker->email(),
            'address' => $this->faker->address(),
        ];
    }
}
