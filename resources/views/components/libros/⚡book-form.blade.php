<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use Livewire\Attributes\On;

new class extends Component
{
    // --- Colecciones para los Selects ---
    public $authors = [];
    public $genres = [];

    // --- Campos de la tabla `books` ---
    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('required|exists:authors,id')]
    public $author_id = '';

    #[Validate('required|integer|min:1')]
    public int $total_copies = 1;

    #[Validate('nullable|string|max:20')]
    public string $isbn = '';

    #[Validate('nullable|integer|min:1000|max:2100')]
    public ?int $published_year = null;

    // --- Campos de la tabla `book_details` ---
    #[Validate('nullable|string')]
    public string $summary = '';

    #[Validate('nullable|string|max:50')]
    public string $language = '';

    #[Validate('nullable|integer|min:1')]
    public ?int $page_count = null;

    // --- Campos para `book_genre` ---
    #[Validate('required|array|min:1', message: 'Debes seleccionar al menos un género.')]
    public array $selectedGenres = [];

    // mount() se ejecuta una sola vez al cargar la página
    public function mount()
    {
        $this->authors = Author::orderBy('name')->get();
        $this->genres = Genre::orderBy('name')->get();
    }

    public function save()
    {
        // 1. Validar todos los datos
        $this->validate();

        // 2. Ejecutar la transacción
        DB::transaction(function () {
            
            // A. Crear el libro principal
            $book = Book::create([
                'title' => $this->title,
                'author_id' => $this->author_id,
                'isbn' => $this->isbn,
                'published_year' => $this->published_year,
                'total_copies' => $this->total_copies,
                'available_copies' => $this->total_copies, // Al registrar, todas están disponibles
            ]);

            // B. Crear el detalle (Asegúrate de tener el método details() en el modelo Book)
            $book->detail()->create([
                'summary' => $this->summary,
                'language' => $this->language,
                'page_count' => $this->page_count,
            ]);

            // C. Sincronizar los géneros seleccionados en la tabla pivote
            $book->genres()->sync($this->selectedGenres);
        });

        // 3. Redirigir al catálogo con éxito
        $this->redirect(route('books.index'), navigate: true);
    }

    #[On('author-created')] 
    public function refreshAuthors($newAuthorId)
    {
        // 1. Volvemos a consultar la base de datos para incluir al nuevo autor
        $this->authors = Author::orderBy('name')->get();
        
        // 2. Asignamos el ID del nuevo autor al select para que quede seleccionado
        $this->author_id = $newAuthorId;
    }

    #[On('genre-created')] 
    public function refreshGenres($newGenreId)
    {
        // 1. Volvemos a consultar la base de datos para incluir al nuevo género
        $this->genres = Genre::orderBy('name')->get();
        
        // 2. Asignamos el ID del nuevo género al select para que quede seleccionado
        $this->selectedGenres = [$newGenreId];
    }
};
?>

<div class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8">
    
    <div class="mb-8">
        <flux:heading size="xl">Registrar Nuevo Libro</flux:heading>
        <flux:subheading class="mb-4 text-zinc-800" >Ingresa la información general, los detalles físicos y clasifica el libro.</flux:subheading>
    </div>

    <form wire:submit="save" class="space-y-8" >
        
        <div class="bg-white p-6 rounded-lg shadow-sm border border-zinc-200 mb-4">
            <h3 class="text-lg font-medium text-zinc-900 mb-4">Datos Principales</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <flux:input wire:model="title" label="Título del Libro" placeholder="Ej: Cien años de soledad" />

                <div class="pt-6">
                    <flux:label class="mb-2">Autor</flux:label>
                    <div class="flex items-center gap-2">
                        <div class="flex-1">
                            <flux:select wire:model="author_id" placeholder="Selecciona un autor...">
                                @foreach($authors as $author)
                                    <flux:select.option value="{{ $author->id }}">{{ $author->name }}</flux:select.option>
                                @endforeach
                            </flux:select>
                        </div>

                        <div class="shrink-0">
                            <livewire:author.author-form />
                        </div>
                    </div>
                </div>

                <flux:input wire:model="isbn" label="ISBN (Opcional)" mask="999-99-99999-99-9" placeholder="Ej: 978-3-16-148410-0" />
                
                <flux:input wire:model="published_year" type="number" label="Año de Publicación" placeholder="Ej: 1967" min="1000" max="2100" />
                
                <div class="md:col-span-2">
                    <flux:input wire:model="total_copies" type="number" label="Copias Totales a Ingresar" description="¿Cuántos ejemplares físicos de este libro estás agregando a la biblioteca?" min="1" />
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-zinc-200 mb-4">
            <h3 class="text-lg font-medium text-zinc-900 mb-4">Detalles Extendidos</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="md:col-span-2">
                    <flux:textarea wire:model="summary" label="Sinopsis / Resumen" rows="3" placeholder="Escribe un breve resumen del libro..." />
                </div>

                <flux:input wire:model="language" label="Idioma" placeholder="Ej: Español, Inglés..." />
                
                <flux:input wire:model="page_count" type="number" label="Cantidad de Páginas" placeholder="Ej: 417" />
                
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-zinc-200 mb-4 flex items-center justify-between">
            <flux:fieldset>
                <flux:legend>Géneros</flux:legend>
                <flux:description>Selecciona los géneros a los que pertenece el libro.</flux:description>
                <div class="flex gap-4 *:gap-x-2">
                    @foreach($genres as $genre)
                        <flux:checkbox wire:model="selectedGenres" value="{{ $genre->id }}" label="{{ $genre->name }}" />
                    @endforeach
                </div>
            </flux:fieldset>

            <div class="shrink-0">
                <livewire:genres.genres-form />
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <flux:button href="{{ route('books.index') }}" wire:navigate variant="ghost">Cancelar</flux:button>
            <flux:button type="submit" variant="primary">Guardar Libro</flux:button>
        </div>

        

    </form>
</div>