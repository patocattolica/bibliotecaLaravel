<?php

use Livewire\Component;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;


new class extends Component {
    use WithPagination;

    public $sortBy = 'books.id';
    public $sortDirection = 'asc';
    public $search = '';    




    #[Computed]
    public function books()
    {
        // 1. INICIO DE LA CONSULTA Y BÚSQUEDA
        // Creamos la consulta base. Usamos when() para que el filtro solo se aplique
        // si el usuario ha escrito algo en la barra de búsqueda ($this->search).
        $query = Book::query()->when($this->search, function ($q) {
            // Agrupamos en un where() para encerrar todo en paréntesis lógicos: (A o B o C)
            $q->where(function ($q) {
                // Buscamos coincidencias en el título de la tabla books (ilike ignora mayúsculas/minúsculas en PostgreSQL)
                $q->where('books.title', 'ilike', "%{$this->search}%")
                    // También buscamos coincidencias en el ISBN
                    ->orWhere('books.isbn', 'ilike', "%{$this->search}%")
                    // Buscamos dentro de la RELACIÓN 'author' (Busca todos los libros cuyo nombre del autor coincida)
                    ->orWhereHas(
                        'author',
                        fn($q) =>
                        $q->where('name', 'ilike', "%{$this->search}%")
                    )
                    // Buscamos dentro de la RELACIÓN 'genres' (Busca todos los libros de géneros que coincidan)
                    ->orWhereHas(
                        'genres',
                        fn($q) =>
                        $q->where('name', 'ilike', "%{$this->search}%")
                    );
            });
        });

        // 2. ORDENAMIENTO DINÁMICO DE COLUMNAS
        // La estructura 'match' (de PHP 8+) evalúa por qué columna queremos ordenar
        match ($this->sortBy) {
            // Caso A: El usuario hizo clic en ordenar por Autor.
            // Para ordenar por una relación "belongsTo", hacemos una subconsulta (subquery).
            'authors.name' => $query->orderBy(
                Author::select('name') // Seleccionamos solo el nombre del autor
                    ->whereColumn('authors.id', 'books.author_id') // Que concuerde con el libro actual
                    ->limit(1), // Limitamos a 1 registro por rendimiento
                $this->sortDirection // Usamos 'asc' o 'desc' según corresponda
            ),

            // Caso B: El usuario ordenó por Género.
            // Los géneros tienen una relación "Muchos a Muchos", así que la subconsulta
            // necesita unir la tabla pivote (book_genre) para encontrar la relación.
            'genres.name' => $query->orderBy(
                Genre::select('name')
                    ->join('book_genre', 'book_genre.genre_id', '=', 'genres.id')
                    ->whereColumn('book_genre.book_id', 'books.id')
                    ->limit(1),
                $this->sortDirection
            ),

            // Caso Default: Se activa al ordenar por campos de la propia tabla books (ID, Titulo, Copias, etc)
            default => $this->sortBy
                // Si la variable $sortBy tiene texto (ej: "books.title"), ordena normalmente
                ? $query->orderBy($this->sortBy, $this->sortDirection)
                // Si la variable está vacía, no hace nada adicional (retorna null)
                : null,
        };

        // 3. RESULTADO PAGINADO
        // Finalizamos retornando la consulta dividida en páginas de 5 en 5,
        // lo que creará los enlaces de paginación automáticamente en nuestro Blade.
        return $query->paginate(5);
    }

    public function sort($column)
    {
        // 1. Verificamos si la columna a ordenar es la misma que ya teníamos seleccionada
        if ($this->sortBy === $column) {
            // 2. Si ya estábamos ordenando por esta columna, simplemente invertimos la dirección
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }
};
?>

<div>
    <flux:header class="sticky top-0 z-10 bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700 p-4 flex flex-col md:flex-row md:items-center gap-4">
        <flux:heading size="xl" class="shrink-0">Libros</flux:heading>

        <div class="flex flex-1 items-center gap-4 w-full">
            <flux:input wire:model.live="search" placeholder="Buscar..." icon="magnifying-glass" class="flex-1" />
            <flux:button icon="plus" class="shrink-0" href="{{ route('books.create') }}" wire:navigate variant="primary">
                Crear
            </flux:button>
        </div>
    </flux:header>
    <flux:table :paginate="$this->books">
        <flux:table.columns sticky class="bg-white dark:bg-zinc-900">
            <flux:table.column sortable :sorted="$sortBy === 'books.id'" :direction="$sortDirection" wire:click="sort('books.id')">Id</flux:table.column>
            <flux:table.column sortable :sorted="$sortBy === 'books.title'" :direction="$sortDirection" wire:click="sort('books.title')">Titulo</flux:table.column>
            <flux:table.column sortable :sorted="$sortBy === 'authors.name'" :direction="$sortDirection" wire:click="sort('authors.name')">Autor</flux:table.column>
            <flux:table.column sortable :sorted="$sortBy === 'genres.name'" :direction="$sortDirection" wire:click="sort('genres.name')">Géneros</flux:table.column>
            <flux:table.column sortable :sorted="$sortBy === 'books.total_copies'" :direction="$sortDirection" wire:click="sort('books.total_copies')">Cantidad</flux:table.column>
            <flux:table.column sortable :sorted="$sortBy === 'books.available_copies'" :direction="$sortDirection" wire:click="sort('books.available_copies')">Cantidad disponible</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @foreach ($this->books as $book)
            <flux:table.row>
                <flux:table.cell>{{ $book->id }}</flux:table.cell>
                <flux:table.cell>{{ $book->title }}</flux:table.cell>
                <flux:table.cell>{{ $book->author->name }}</flux:table.cell>
                <flux:table.cell>{{ $book->genres->pluck('name')->implode(', ') }}</flux:table.cell>
                <flux:table.cell>{{ $book->total_copies }}</flux:table.cell>
                <flux:table.cell>{{ $book->available_copies }}</flux:table.cell>
            </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>
</div>