<?php

namespace Database\Factories;
use App\Models\Cook;
use App\Http\Seeders\DatabaseSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cook>
 */
class CookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'slug' => $this->faker->unique()->slug(),
            'specialty' => $this->faker->word(),
            'bio' => $this->faker->paragraph(),
            'email' => $this->faker->unique()->safeEmail(),
            'image_url' => $this->faker->imageUrl(800, 600, 'food', true),
            'description' => $this->faker->sentence(),
            'Category' => $this->faker->word(),
            'ingredients'=>$this->faker->text(),
            'price' => $this->faker->randomFloat(2, 5, 100),
            'available' => $this->faker->boolean(),
        ];
    }
}
