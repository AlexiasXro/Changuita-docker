<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserProfileFactory extends Factory
{
    protected $model = \App\Models\UserProfile::class;

    public function definition()
    {
        return [
            'user_id' => \App\Models\User::factory(), // crea un usuario si no existe
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'birth_date' => $this->faker->date('Y-m-d', '2000-01-01'),
            'gender' => $this->faker->randomElement(['female', 'male', 'other']),
            'address' => $this->faker->streetAddress(),
            'province' => $this->faker->state(),
            'locality' => $this->faker->city(),
            'phone_number' => $this->faker->phoneNumber(),
            'document_number' => $this->faker->unique()->numerify('##########'),
            'profile_picture' => $this->faker->imageUrl(200, 200, 'people'),
            'profile_summary' => $this->faker->paragraph(),
            'skills' => implode(', ', $this->faker->words(5)),
            'education' => $this->faker->sentence(),
        ];
    }
}
