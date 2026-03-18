<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genre;
use App\Models\Author;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Géneros
        $genres = Genre::insert([
            ['name' => 'Ficción',    'description' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ciencia',    'description' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Historia',   'description' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tecnología', 'description' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $genreIds = Genre::pluck('id');

        // Autores con sus libros
        $author1 = Author::create([
            'name'        => 'Gabriel García Márquez',
            'nationality' => 'Colombiana',
            'birth_date'  => '1927-03-06',
        ]);

        $book1 = $author1->books()->create([
            'title'            => 'Cien años de soledad',
            'isbn'             => '978-0-06-088328-7',
            'published_year'   => 1967,
            'total_copies'     => 3,
            'available_copies' => 2,
        ]);

        // Asociar géneros (N:M)
        $book1->genres()->attach([$genreIds[0], $genreIds[2]]);

        // Crear detalle (1:1)
        $book1->detail()->create([
            'summary'    => 'La historia de la familia Buendía a lo largo de siete generaciones.',
            'language'   => 'Español',
            'pages' => 471,
            'cover_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQQgKGtkpWu0AnOfO6zlQRP4f7ix9BTBgZ86xbflL1N4VBJHmy4B4UU4zYszqONanLMl8daD3hnZ9KSdb4lRS3npKvTidBkslHsh1uyKbg&s=10',
        ]);

        $author2 = Author::create([
            'name'        => 'Robert C. Martin',
            'nationality' => 'Estadounidense',
            'birth_date'  => '1952-01-01',
        ]);

        $book2 = $author2->books()->create([
            'title'            => 'Clean Code',
            'isbn'             => '978-0-13-235088-4',
            'published_year'   => 2008,
            'total_copies'     => 2,
            'available_copies' => 2,
        ]);

        $book2->genres()->attach([$genreIds[3]]);

        $book2->detail()->create([
            'summary'    => 'Principios y prácticas para escribir código limpio y mantenible.',
            'language'   => 'Inglés',
            'pages' => 431,
            'cover_image' => 'https://elpythonista.com/wp-content/uploads/2020/10/Clean_Code-portada-1024x576.jpg',
        ]);
    }
}
