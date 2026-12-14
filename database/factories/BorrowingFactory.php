<?php

namespace Database\Factories;

use App\Models\Borrowing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Borrowing>
 */
class BorrowingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
            $list = [
                ['Alice Johnson', '456789123'],
                ['Bob Brown', '789123456'],
                ['Charlie Davis', '321654987'],
                ['Emily Wilson', '654987321'],
                ['Frank Miller', '147258369'],
                ['Grace Lee', '963852741'],
                ['Henry Clark', '258369147'],
                ['Isabella Lewis', '369147258'],
                ['Jack Walker', '741852963'],
                ['Katherine Hall', '852963741'],
                ['Liam Allen', '963741852'],
                ['Mia Young', '159357486'],
                ['Noah Hernandez', '753951486'],
            ];

            [$borrower_name, $borrower_id_number] = $this->faker->randomElement($list);
            return [
                'book_id' => \App\Models\Book::inRandomOrder()->value('id'),
                'borrower_name' => $borrower_name,
                'borrower_id_number' => $borrower_id_number,
                'borrowed_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
                'due_date' => $this->faker->dateTimeBetween('now', '+1 month'),
                'returned_at' => null,
            ];
    }
}