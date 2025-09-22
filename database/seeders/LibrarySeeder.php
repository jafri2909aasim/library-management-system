<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Hash;

class LibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@library.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '123-456-7890',
            'address' => '123 Admin Street, City, State 12345'
        ]);

        // Create visitor users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'visitor',
            'phone' => '123-456-7891',
            'address' => '456 Reader Lane, City, State 12345'
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'visitor',
            'phone' => '123-456-7892',
            'address' => '789 Book Street, City, State 12345'
        ]);

        // Create categories
        $categories = [
            ['name' => 'Fiction', 'description' => 'Novels, short stories, and other fictional works'],
            ['name' => 'Non-Fiction', 'description' => 'Biographies, history, science, and other factual works'],
            ['name' => 'Science Fiction', 'description' => 'Science fiction and fantasy novels'],
            ['name' => 'Mystery', 'description' => 'Mystery and thriller novels'],
            ['name' => 'Romance', 'description' => 'Romance novels and love stories'],
            ['name' => 'Biography', 'description' => 'Biographies and autobiographies'],
            ['name' => 'History', 'description' => 'Historical works and accounts'],
            ['name' => 'Science', 'description' => 'Scientific books and textbooks'],
            ['name' => 'Technology', 'description' => 'Technology and computer science books'],
            ['name' => 'Art', 'description' => 'Art books, photography, and design']
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create books
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '978-0-7432-7356-5',
                'description' => 'A classic American novel set in the Jazz Age, exploring themes of wealth, love, and the American Dream.',
                'category_id' => 1,
                'total_copies' => 3,
                'available_copies' => 3,
                'publisher' => 'Scribner',
                'publication_year' => 1925
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '978-0-06-112008-4',
                'description' => 'A gripping tale of racial injustice and childhood innocence in the American South.',
                'category_id' => 1,
                'total_copies' => 2,
                'available_copies' => 2,
                'publisher' => 'J.B. Lippincott & Co.',
                'publication_year' => 1960
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '978-0-452-28423-4',
                'description' => 'A dystopian social science fiction novel about totalitarian control and surveillance.',
                'category_id' => 3,
                'total_copies' => 4,
                'available_copies' => 4,
                'publisher' => 'Secker & Warburg',
                'publication_year' => 1949
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '978-0-14-143951-8',
                'description' => 'A romantic novel about Elizabeth Bennet and Mr. Darcy in Georgian England.',
                'category_id' => 5,
                'total_copies' => 3,
                'available_copies' => 3,
                'publisher' => 'T. Egerton, Whitehall',
                'publication_year' => 1813
            ],
            [
                'title' => 'The Da Vinci Code',
                'author' => 'Dan Brown',
                'isbn' => '978-0-307-26520-1',
                'description' => 'A mystery thriller involving secret societies, religious history, and art.',
                'category_id' => 4,
                'total_copies' => 2,
                'available_copies' => 2,
                'publisher' => 'Doubleday',
                'publication_year' => 2003
            ],
            [
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'isbn' => '978-1-4516-4853-9',
                'description' => 'The exclusive biography of Steve Jobs, co-founder of Apple Inc.',
                'category_id' => 6,
                'total_copies' => 2,
                'available_copies' => 2,
                'publisher' => 'Simon & Schuster',
                'publication_year' => 2011
            ],
            [
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'isbn' => '978-0-553-38016-3',
                'description' => 'A popular science book about cosmology and theoretical physics.',
                'category_id' => 8,
                'total_copies' => 3,
                'available_copies' => 3,
                'publisher' => 'Bantam Books',
                'publication_year' => 1988
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '978-0-13-235088-4',
                'description' => 'A handbook of agile software craftsmanship focusing on writing clean, maintainable code.',
                'category_id' => 9,
                'total_copies' => 2,
                'available_copies' => 2,
                'publisher' => 'Prentice Hall',
                'publication_year' => 2008
            ],
            [
                'title' => 'The Art of War',
                'author' => 'Sun Tzu',
                'isbn' => '978-1-59030-963-7',
                'description' => 'An ancient Chinese military treatise on strategy and warfare.',
                'category_id' => 7,
                'total_copies' => 1,
                'available_copies' => 1,
                'publisher' => 'Shambhala Publications',
                'publication_year' => -500
            ],
            [
                'title' => 'The Starry Night',
                'author' => 'Vincent van Gogh',
                'isbn' => '978-0-7148-4332-2',
                'description' => 'A comprehensive study of Van Gogh\'s most famous painting and his artistic techniques.',
                'category_id' => 10,
                'total_copies' => 1,
                'available_copies' => 1,
                'publisher' => 'Phaidon Press',
                'publication_year' => 2010
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Create some sample borrowings
        $john = User::where('email', 'john@example.com')->first();
        $jane = User::where('email', 'jane@example.com')->first();
        
        $book1 = Book::where('title', 'The Great Gatsby')->first();
        $book2 = Book::where('title', '1984')->first();
        $book3 = Book::where('title', 'Clean Code')->first();

        // John borrows The Great Gatsby
        Borrowing::create([
            'user_id' => $john->id,
            'book_id' => $book1->id,
            'borrowed_date' => now()->subDays(5)->toDateString(),
            'due_date' => now()->addDays(9)->toDateString(),
            'status' => 'borrowed'
        ]);
        $book1->decrement('available_copies');

        // Jane borrows 1984
        Borrowing::create([
            'user_id' => $jane->id,
            'book_id' => $book2->id,
            'borrowed_date' => now()->subDays(3)->toDateString(),
            'due_date' => now()->addDays(11)->toDateString(),
            'status' => 'borrowed'
        ]);
        $book2->decrement('available_copies');

        // John borrows Clean Code
        Borrowing::create([
            'user_id' => $john->id,
            'book_id' => $book3->id,
            'borrowed_date' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(3)->toDateString(),
            'status' => 'overdue'
        ]);
        $book3->decrement('available_copies');
    }
}
