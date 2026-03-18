<?php

use Livewire\Component;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;


new class extends Component {
    use WithPagination;

    public $sortBy = '';
    public $sortDirection = 'desc';
    public $search = '';




    #[Computed]
    public function books()
    {
        $query = Book::query()->when($this->search, function ($q) {
            $q->where(function ($q) {
                $q->where('books.title', 'ilike', "%{$this->search}%")
                    ->orWhere('books.isbn', 'ilike', "%{$this->search}%")
                    ->orWhereHas(
                        'author',
                        fn($q) =>
                        $q->where('name', 'ilike', "%{$this->search}%")
                    )
                    ->orWhereHas(
                        'genres',
                        fn($q) =>
                        $q->where('name', 'ilike', "%{$this->search}%")
                    );
            });
        });


        match ($this->sortBy) {
            'authors.name' => $query->orderBy(
                Author::select('name')
                    ->whereColumn('authors.id', 'books.author_id')
                    ->limit(1),
                $this->sortDirection
            ),
            'genres.name' => $query->orderBy(
                Genre::select('name')
                    ->join('book_genre', 'book_genre.genre_id', '=', 'genres.id')
                    ->whereColumn('book_genre.book_id', 'books.id')
                    ->limit(1),
                $this->sortDirection
            ),
            default => $this->sortBy
                ? $query->orderBy($this->sortBy, $this->sortDirection)
                : null,
        };

        return $query->paginate(5);
    }

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            // Si ya está ordenando por esa columna, invertir dirección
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
    <flux:header class="sticky top-0 z-10 bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700 p-4">
        <flux:heading size="xl" class="flex-1">Libros</flux:heading>
        <flux:input wire:model.live="search" placeholder="Buscar..." icon="magnifying-glass" />
        <flux:button icon="plus">
            Crear
        </flux:button>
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