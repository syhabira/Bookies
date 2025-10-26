<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BorrowingSeeder extends Seeder
{
    /**
     * Seed borrowing records using existing students and books.
     */
    public function run(): void
    {
        $faker = fake();

        $students = User::where('role', 'student')->get();
        if ($students->isEmpty()) {
            $students = User::factory()->count(10)->create();
        }

        $books = Book::all();
        if ($books->isEmpty()) {
            $books = Book::factory()->count(12)->create();
        }

        $totalBorrowings = min(25, $students->count() * 2);

        Borrowing::factory()
            ->count($totalBorrowings)
            ->state(function () use ($faker, $students, $books) {
                $student = $students->random();
                $book = $books->random();

                $borrowedAt = Carbon::instance($faker->dateTimeBetween('-6 weeks', 'now'));
                $returnDate = (clone $borrowedAt)->addDays($faker->numberBetween(3, 14));
                $status = $faker->randomElement(Borrowing::statuses());
                $statusUpdatedAt = $status === Borrowing::STATUS_PROCESSING
                    ? null
                    : Carbon::instance($faker->dateTimeBetween($borrowedAt, 'now'));

                $maxQuantity = max(1, min(3, $book->quantity));

                return [
                    'user_id' => $student->id,
                    'book_id' => $book->id,
                    'borrower_name' => $student->name,
                    'quantity' => $faker->numberBetween(1, $maxQuantity),
                    'status' => $status,
                    'borrowed_at' => $borrowedAt,
                    'return_date' => $returnDate,
                    'status_updated_at' => $statusUpdatedAt,
                    'notes' => $faker->boolean(30) ? $faker->sentence() : null,
                ];
            })
            ->create();
    }
}
