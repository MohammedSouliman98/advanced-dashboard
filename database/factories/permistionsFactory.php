<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\permistions>
 */
class permistionsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
              
        'user_id' =>  User::inRandomOrder()->first()->id,
        'المشتريات' => $this->faker->boolean(),
        'العملاء' => $this->faker->boolean(),
        'الموردين' => $this->faker->boolean(),
        'انشاء فاتوره مبيعات' => $this->faker->boolean(),
        'الاشعارات' => $this->faker->boolean(),
        'ملاحظات زيل الفاتوره' => $this->faker->boolean(),
        'قارئ الاسعار' => $this->faker->boolean(),
        'اصدار التطبيق' => $this->faker->boolean(),
        'ايقونات سوشيال ميديا' => $this->faker->boolean(),
        'البيانات و النسخ الاحتبياطي' => $this->faker->boolean(),
        'نسخ الاحتبياطي في جهازك' => $this->faker->boolean(),

        ];
    }
}
