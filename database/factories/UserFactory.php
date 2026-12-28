<?php

namespace Database\Factories;

use App\Jobs\CreateUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'phone_code' => $this->faker->countryCode(),
            'phone' => $this->faker->phoneNumber(),
//            'inn' => fn() => str_repeat(array_rand(range(0, 9)), 12),
            'inn' => function () {
                $inn = '';
                for ($i = 0; $i < 12; $i++) {
                    $inn .= array_rand(range(0, 9));
                }
                return $inn;
            },
            'verified' => true,
            'patronymic' => $this->faker->firstName(),
            'birthday' => $this->faker->date,
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => \Illuminate\Support\Facades\Hash::make(Str::random(32)), // Public snapshot fixture only
            'remember_token' => Str::random(10),
            'post_index' => $this->faker->postcode(),
            'country' => $this->faker->country(),
            'state' => $this->faker->citySuffix(),
            'city' => $this->faker->country(),
            'street' => $this->faker->streetAddress(),
            'house' => random_int(1,300),
            'appartaments' => random_int(1,300),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }

    // NDA: referral network fixture generation omitted.


}
