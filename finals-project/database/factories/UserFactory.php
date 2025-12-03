<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fullName = fake()->name();
        $firstTwoWords = collect(preg_split('/\s+/', trim($fullName)))
            ->filter()
            ->take(2)
            ->implode(' ');

        $accountSlug = Str::slug($firstTwoWords, '');
        if ($accountSlug === '') {
            $accountSlug = 'user'.Str::random(5);
        }

        // Ensure email uniqueness while keeping the accountSlug visible.
        $base = $accountSlug;
        $email = "{$base}@jobbridge.test";
        while (User::where('email', $email)->exists()) {
            $base = $accountSlug.Str::random(3);
            $email = "{$base}@jobbridge.test";
        }

        return [
            'name' => $fullName,
            'email' => $email,
            'email_verified_at' => now(),
            'role' => 'applicant',
            'user_type' => null,
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'language_preference' => fake()->randomElement(['en', 'fil']),
            'avatar' => fake()->imageUrl(128, 128, 'people'),
            'bio' => fake()->sentence(),
            'preferences' => [
                'notifications' => fake()->randomElement(['email', 'sms', 'both']),
                'salary_min' => fake()->numberBetween(15000, 90000),
            ],
            // Password matches the account name (first two words), per request.
            'password' => Hash::make($accountSlug),
            'remember_token' => Str::random(10),
            'two_factor_secret' => Str::random(10),
            'two_factor_recovery_codes' => Str::random(10),
            'two_factor_confirmed_at' => now(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the model does not have two-factor authentication configured.
     */
    public function withoutTwoFactor(): static
    {
        return $this->state(fn (array $attributes) => [
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);
    }
}
