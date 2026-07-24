<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Fine;
use App\Models\Publisher;
use App\Models\ReadingRoom;
use App\Models\ReadingRoomBooking;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Staff & members ---
        $admin = User::create([
            'name' => 'Nakato Grace',
            'email' => 'admin@library.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'member_code' => 'LIB-2026-00001',
        ]);

        $librarian = User::create([
            'name' => 'Okello Brian',
            'email' => 'librarian@library.test',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'member_code' => 'LIB-2026-00002',
        ]);

        $members = collect([
            ['Esau Kironde', '2024/DCS/AAY/1516', 'Computer Science'],
            ['Amanya Patience', '2023/BIT/AAX/0221', 'Information Technology'],
            ['Tumwesigye Arthur', '2022/BSE/AAZ/0987', 'Software Engineering'],
            ['Nabirye Sarah', '2024/BCS/AAB/1123', 'Computer Science'],
            ['Kato Dennis', '2023/BSC/AAC/0456', 'Statistics'],
        ])->map(fn ($m, $i) => User::create([
            'name' => $m[0],
            'email' => Str::slug($m[0]) . '@student.test',
            'password' => Hash::make('password'),
            'role' => 'member',
            'student_id' => $m[1],
            'faculty' => $m[2],
            'member_code' => 'LIB-2026-' . str_pad((string) ($i + 3), 5, '0', STR_PAD_LEFT),
            'membership_expires_at' => now()->addYear(),
        ]));

        // --- Categories ---
        $categoryData = [
            ['Computer Science', 'QA'], ['Engineering', 'TA'], ['Business & Management', 'HD'],
            ['Law', 'KZ'], ['Medicine', 'RC'], ['Literature & Fiction', 'PR'],
            ['History', 'DT'], ['Mathematics', 'QA2'],
        ];
        $categories = collect($categoryData)->map(fn ($c) => Category::create([
            'name' => $c[0], 'slug' => Str::slug($c[0]), 'shelf_prefix' => $c[1],
        ]));

        // --- Publishers ---
        $publishers = collect(['Fountain Publishers', 'Pearson Education', "O'Reilly Media", 'Macmillan Uganda', 'Cambridge University Press'])
            ->map(fn ($p) => Publisher::create(['name' => $p]));

        // --- Books ---
        $bookData = [
            ['Introduction to Algorithms', 'Computer Science', ['Thomas H. Cormen'], 2022, 9],
            ['Clean Code', 'Computer Science', ['Robert C. Martin'], 2021, 4],
            ['Database System Concepts', 'Computer Science', ['Abraham Silberschatz'], 2023, 6],
            ['Design Patterns', 'Computer Science', ['Erich Gamma', 'Richard Helm'], 2020, 3],
            ['Principles of Economics', 'Business & Management', ['N. Gregory Mankiw'], 2022, 5],
            ['The Lean Startup', 'Business & Management', ['Eric Ries'], 2019, 4],
            ['Uganda: A Modern History', 'History', ['Phares Mutibwa'], 2018, 3],
            ['Things Fall Apart', 'Literature & Fiction', ['Chinua Achebe'], 1994, 6],
            ['A Grain of Wheat', 'Literature & Fiction', ["Ngũgĩ wa Thiong'o"], 1998, 4],
            ['Calculus: Early Transcendentals', 'Mathematics', ['James Stewart'], 2021, 5],
            ['Structural Analysis', 'Engineering', ['R.C. Hibbeler'], 2020, 3],
            ["Gray's Anatomy for Students", 'Medicine', ['Richard Drake'], 2023, 4],
            ['Constitutional Law of Uganda', 'Law', ['Kanyeihamba George'], 2019, 3],
            ['Artificial Intelligence: A Modern Approach', 'Computer Science', ['Stuart Russell', 'Peter Norvig'], 2022, 7],
            ['Networking All-in-One', 'Computer Science', ['Doug Lowe'], 2021, 2],
        ];

        $allCopies = collect();

        foreach ($bookData as [$title, $catName, $authorNames, $year, $copyCount]) {
            $category = $categories->firstWhere('name', $catName);
            $book = Book::create([
                'title' => $title,
                'isbn' => (string) fake()->unique()->isbn13(),
                'call_number' => $category->shelf_prefix . ' ' . rand(100, 999) . '.' . rand(1, 9),
                'category_id' => $category->id,
                'publisher_id' => $publishers->random()->id,
                'published_year' => $year,
                'edition' => rand(1, 5) . 'th Edition',
                'description' => 'A well-regarded text widely used in university coursework, held in the main collection and available for both short-term and standard loan periods.',
                'shelf_location' => rand(1, 40),
                'times_borrowed' => rand(2, 60),
            ]);

            $authorIds = collect($authorNames)->map(fn ($n) => Author::firstOrCreate(['name' => $n])->id);
            $book->authors()->sync($authorIds);

            $prefix = strtoupper(Str::substr($title, 0, 3));
            for ($i = 1; $i <= $copyCount; $i++) {
                $copy = BookCopy::create([
                    'book_id' => $book->id,
                    'barcode' => $prefix . '-' . $book->id . '-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                    'status' => 'available',
                ]);
                $allCopies->push($copy);
            }
        }

        // --- Some active + historical borrowings, fines, reviews ---
        $sampleCopies = $allCopies->random(8);
        foreach ($sampleCopies as $i => $copy) {
            $borrower = $members->random();
            $borrowedAt = now()->subDays(rand(3, 20));
            $dueAt = $borrowedAt->copy()->addDays(14);
            $isOverdue = $i < 3;

            $borrowing = Borrowing::create([
                'book_copy_id' => $copy->id,
                'user_id' => $borrower->id,
                'issued_by' => $librarian->id,
                'borrowed_at' => $borrowedAt,
                'due_at' => $isOverdue ? now()->subDays(rand(1, 6)) : now()->addDays(rand(1, 10)),
            ]);

            $copy->update(['status' => 'borrowed']);
        }

        // A few completed loans with fines (history)
        for ($i = 0; $i < 4; $i++) {
            $book = Book::inRandomOrder()->first();
            $copy = $book->copies()->first();
            if (!$copy) continue;

            $borrower = $members->random();
            $borrowedAt = now()->subDays(rand(20, 40));
            $dueAt = $borrowedAt->copy()->addDays(14);
            $returnedLate = $dueAt->copy()->addDays(rand(1, 5));

            $borrowing = Borrowing::create([
                'book_copy_id' => $copy->id,
                'user_id' => $borrower->id,
                'issued_by' => $librarian->id,
                'borrowed_at' => $borrowedAt,
                'due_at' => $dueAt,
                'returned_at' => $returnedLate,
            ]);

            Fine::create([
                'borrowing_id' => $borrowing->id,
                'user_id' => $borrower->id,
                'amount' => rand(1, 4) * 500,
                'reason' => 'Overdue return',
                'paid' => (bool) rand(0, 1),
            ]);
        }

        // Reviews
        foreach (Book::inRandomOrder()->take(6)->get() as $book) {
            Review::create([
                'book_id' => $book->id,
                'user_id' => $members->random()->id,
                'rating' => rand(3, 5),
                'comment' => fake()->sentence(12),
            ]);
            $book->update([
                'reviews_count' => $book->reviews()->count(),
                'average_rating' => round($book->reviews()->avg('rating'), 2),
            ]);
        }

        // --- Reading rooms ---
        $rooms = collect([
            ['Silent Study Wing A', 'Ground Floor', 40],
            ['Group Discussion Room', '1st Floor', 12],
            ['Postgraduate Reading Room', '2nd Floor', 20],
        ])->map(fn ($r) => ReadingRoom::create([
            'name' => $r[0], 'floor' => $r[1], 'capacity' => $r[2],
        ]));

        ReadingRoomBooking::create([
            'reading_room_id' => $rooms->first()->id,
            'user_id' => $members->first()->id,
            'seat_number' => 14,
            'booking_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'status' => 'booked',
        ]);

        // --- A reservation queue example ---
        $popularBook = Book::orderByDesc('times_borrowed')->first();
        Reservation::create([
            'book_id' => $popularBook->id,
            'user_id' => $members->last()->id,
            'status' => 'queued',
            'reserved_at' => now()->subHours(5),
        ]);

        $this->command->info('Library system seeded. Login as admin@library.test / password');
    }
}
