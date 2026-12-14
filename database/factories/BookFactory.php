<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $list = [
            ['Noli Me Tangere', 'Jose Rizal', '9780000000001', 'Fiction'],
            ['A Brief History of Time', 'Stephen Hawking', '9780000000002', 'Science'],
            ['Clean Code', 'Robert C. Martin', '9780000000003', 'IT'],
            ['The Great Gatsby', 'F. Scott Fitzgerald', '9780000000004', 'Fiction'],
            ['To Kill a Mockingbird', 'Harper Lee', '9780000000005', 'Fiction'],
            ['1984', 'George Orwell', '9780000000006', 'Fiction'],
            ['The Catcher in the Rye', 'J.D. Salinger', '9780000000007', 'Fiction'],
            ['Pride and Prejudice', 'Jane Austen', '9780000000008', 'Fiction'],
            ['The Hobbit', 'J.R.R. Tolkien', '9780000000009', 'Fantasy'],
            ['The Lord of the Rings', 'J.R.R. Tolkien', '9780000000010', 'Fantasy'],
            ['Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', '9780000000011', 'Fantasy'],
            ['The Da Vinci Code', 'Dan Brown', '9780000000012', 'Thriller'],
            ['Angels & Demons', 'Dan Brown', '9780000000013', 'Thriller'],
            ['The Girl with the Dragon Tattoo', 'Stieg Larsson', '9780000000014', 'Thriller'],
            ['The Hunger Games', 'Suzanne Collins', '9780000000015', 'Dystopian'],
        ];

        [$title, $author, $isbn, $category] = $this->faker->unique()->randomElement($list);

        return [
            'title' => $title,
            'author' => $author,
            'isbn' => $isbn,
            'category' => $category,
            'copies_available' => $this->faker->numberBetween(1, 10),
        ];
    }
}