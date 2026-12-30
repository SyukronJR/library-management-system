<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'Keuangan & Bisnis', 'description' => 'Buku keuangan pribadi, inovasi, dan strategi bisnis.'],
            ['name' => 'Sastra & Fiksi', 'description' => 'Novel, fiksi spekulatif, dan sastra kontemporer.'],
            ['name' => 'Pengembangan Diri', 'description' => 'Refleksi, kebiasaan, dan pengembangan diri.'],
            ['name' => 'Sci-Fi', 'description' => 'Fiksi ilmiah dan dunia alternatif.'],
            ['name' => 'Fantasy', 'description' => 'Fantasi dan cerita rakyat.'],
            ['name' => 'Drama', 'description' => 'Drama psikologis dan karakter.'],
            ['name' => 'Education', 'description' => 'Pembelajaran dan wawasan umum.'],
            ['name' => 'Geography', 'description' => 'Ruang, tempat, dan perjalanan.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::firstOrCreate(
                ['name' => $cat['name']],
                ['description' => $cat['description']]
            );
        }

        $books = [
            // Recommended (4 buku)
            [
                'category_id' => $categories['Keuangan & Bisnis']->id,
                'isbn' => '9780857197689',
                'title' => 'The Psychology of Money',
                'author' => 'Morgan Housel',
                'publisher' => 'Harriman House',
                'publish_year' => 2020,
                'shelf_location' => 'R-01',
                'stock_total' => 5,
            ],
            [
                'category_id' => $categories['Keuangan & Bisnis']->id,
                'isbn' => '9780062916259',
                'title' => 'How Innovation Works',
                'author' => 'Matt Ridley',
                'publisher' => 'Harper',
                'publish_year' => 2020,
                'shelf_location' => 'R-01',
                'stock_total' => 4,
            ],
            [
                'category_id' => $categories['Keuangan & Bisnis']->id,
                'isbn' => '9781328972357',
                'title' => 'Company of One',
                'author' => 'Paul Jarvis',
                'publisher' => 'Houghton Mifflin Harcourt',
                'publish_year' => 2019,
                'shelf_location' => 'R-02',
                'stock_total' => 3,
            ],
            [
                'category_id' => $categories['Sastra & Fiksi']->id,
                'isbn' => '9782226109457',
                'title' => 'Stupore E Tremori',
                'author' => 'Amelie Nothomb',
                'publisher' => 'Albin Michel',
                'publish_year' => 1999,
                'shelf_location' => 'R-03',
                'stock_total' => 3,
            ],

            // Categories (5 buku)
            [
                'category_id' => $categories['Sastra & Fiksi']->id,
                'isbn' => '9780008169312',
                'title' => 'The Bees',
                'author' => 'Laline Paull',
                'publisher' => '4th Estate',
                'publish_year' => 2014,
                'shelf_location' => 'R-04',
                'stock_total' => 4,
            ],
            [
                'category_id' => $categories['Pengembangan Diri']->id,
                'isbn' => '9781737950401',
                'title' => 'Real Help',
                'author' => 'Ayodeji Awosika',
                'publisher' => 'Independent',
                'publish_year' => 2021,
                'shelf_location' => 'R-05',
                'stock_total' => 6,
            ],
            [
                'category_id' => $categories['Drama']->id,
                'isbn' => '9781668012345',
                'title' => 'The Fact of a Body',
                'author' => 'Alexandria Marzano-Lesnevich',
                'publisher' => 'Flatiron Books',
                'publish_year' => 2017,
                'shelf_location' => 'R-06',
                'stock_total' => 2,
            ],
            [
                'category_id' => $categories['Sci-Fi']->id,
                'isbn' => '9780571334650',
                'title' => 'The Room',
                'author' => 'Jonas Karlsson',
                'publisher' => 'Faber & Faber',
                'publish_year' => 2018,
                'shelf_location' => 'R-07',
                'stock_total' => 3,
            ],
            [
                'category_id' => $categories['Geography']->id,
                'isbn' => '9781913380417',
                'title' => 'Through the Breaking',
                'author' => 'Cate Emond',
                'publisher' => 'Indie Press',
                'publish_year' => 2022,
                'shelf_location' => 'R-08',
                'stock_total' => 4,
            ],
        ];

        foreach ($books as $bookData) {
            Book::updateOrCreate(
                ['isbn' => $bookData['isbn']],
                [
                    'category_id' => $bookData['category_id'],
                    'title' => $bookData['title'],
                    'author' => $bookData['author'],
                    'publisher' => $bookData['publisher'],
                    'publish_year' => $bookData['publish_year'],
                    'shelf_location' => $bookData['shelf_location'],
                    'stock_total' => $bookData['stock_total'],
                    'stock_available' => $bookData['stock_total'],
                ]
            );
        }
    }
}