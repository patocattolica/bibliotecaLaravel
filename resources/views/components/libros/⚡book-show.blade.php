<?php

use Livewire\Component;
use App\Models\Book;
use App\Models\BookDetail;


new class extends Component
{
    public Book $book;

    public function mount(Book $book)
    {
        // 1. Usamos la variable $book que entra como parámetro (que SÍ es el Modelo de Eloquent)
        $book->load(['author', 'detail', 'genres', 'loans' => function ($query) {
            $query->orderBy('loan_date', 'desc');
        }]);

        // 2. Sobrescribimos la propiedad de la clase con el modelo ya cargado y con sus relaciones
        $this->book = $book;
    }
};
?>

<div class="max-w-6xl mx-auto p-4 sm:p-6 lg:p-8 space-y-8">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <flux:heading size="xl">{{ $book->title }}</flux:heading>
                <flux:badge :color="$book->available_copies > 0 ? 'green' : 'red'">
                    {{ $book->available_copies }} / {{ $book->total_copies }} Disponibles
                </flux:badge>
            </div>
            <flux:subheading size="lg">por {{ $book->author->name ?? 'Autor desconocido' }}</flux:subheading>
        </div>

        <div class="flex gap-2">
            <flux:button href="{{ route('books.index') }}" wire:navigate variant="subtle" icon="arrow-left">
                Volver
            </flux:button>
            <flux:button href="#" wire:navigate variant="primary" icon="pencil">
                Editar Libro
            </flux:button>
        </div>
    </div>

    <div class="flex flex-wrap gap-2">
        @forelse($book->genres as $genre)
            <span class="px-3 py-1 bg-zinc-100 text-zinc-700 text-sm rounded-full border border-zinc-200">
                {{ $genre->name }}
            </span>
        @empty
            <span class="text-sm text-zinc-400 italic">Sin géneros clasificados</span>
        @endforelse
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-2 space-y-6">
            
            <div class="bg-white p-6 rounded-lg shadow-sm border border-zinc-200">
                <h3 class="text-lg font-medium text-zinc-900 mb-4">Sinopsis</h3>
                <p class="text-zinc-600 leading-relaxed whitespace-pre-line">
                    {{ $book->detail?->summary ?? 'No hay un resumen disponible para este libro.' }}
                </p>
            </div>

            <div class="bg-white p-0 rounded-lg shadow-sm border border-zinc-200 overflow-hidden">
                <div class="p-6 border-b border-zinc-200 flex justify-between items-center bg-zinc-50">
                    <h3 class="text-lg font-medium text-zinc-900">Historial de Préstamos</h3>
                    <flux:button size="sm" variant="filled">Prestar Libro</flux:button>
                </div>
                
                <table class="min-w-full divide-y divide-zinc-200">
                    <thead class="bg-zinc-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Prestatario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Fecha Préstamo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Límite</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-zinc-200">
                        @forelse($book->loans as $loan)
                            <tr class="hover:bg-zinc-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-zinc-900">
                                    {{ $loan->borrower }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">
                                    {{ \Carbon\Carbon::parse($loan->loaned_at)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">
                                    {{ \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($loan->returned_at)
                                        <flux:badge color="zinc" size="sm">Devuelto el {{ \Carbon\Carbon::parse($loan->returned_at)->format('d/m/Y') }}</flux:badge>
                                    @elseif(\Carbon\Carbon::parse($loan->due_date)->isPast())
                                        <flux:badge color="red" size="sm">Vencido</flux:badge>
                                    @else
                                        <flux:badge color="green" size="sm">Activo</flux:badge>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-zinc-500 text-sm">
                                    Este libro nunca ha sido prestado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-zinc-200">
                <h3 class="text-lg font-medium text-zinc-900 mb-4">Ficha Técnica</h3>
                
                <dl class="divide-y divide-zinc-100">
                    <div class="py-3 flex justify-between">
                        <dt class="text-sm font-medium text-zinc-500">ISBN</dt>
                        <dd class="text-sm text-zinc-900">{{ $book->isbn ?? 'N/A' }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-sm font-medium text-zinc-500">Año de Publicación</dt>
                        <dd class="text-sm text-zinc-900">{{ $book->published_year ?? 'N/A' }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-sm font-medium text-zinc-500">Idioma</dt>
                        <dd class="text-sm text-zinc-900">{{ $book->detail?->language ?? 'N/A' }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-sm font-medium text-zinc-500">Páginas</dt>
                        <dd class="text-sm text-zinc-900">{{ $book->detail?->page_count ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>