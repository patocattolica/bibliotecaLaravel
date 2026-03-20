<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Genre;

new class extends Component
{
    //
    #[Validate('required|string|max:255')]
    public string $name = '';
    #[Validate('nullable|string|max:255')]
    public string $description = '';

    public function saveGenre()
    {
        $this->validate();
        $newGenre = Genre::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);
        $this->reset();
        Flux::modal('add-genre')->close();
        $this->dispatch('genre-created', newGenreId: $newGenre->id);
    }
};
?>

<div>
    <flux:modal.trigger name="add-genre">
        <flux:button type="button" icon="plus">Agregar Género</flux:button>
    </flux:modal.trigger>
    
    <flux:modal name="add-genre" flyout variant="floating" class="md:w-lg">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Agregar Género</flux:heading>
                <flux:text class="mt-2">Ingresa los datos del género.</flux:text>
            </div>

            <div class="space-y-8 flex flex-col gap-6">
                <flux:input label="Nombre" wire:model="name" placeholder="Ej: Novela" />
                <flux:input label="Descripción (Opcional)" wire:model="description" placeholder="Escribe una breve descripción del género..." />
                
                <div class="flex">
                    <flux:spacer />
                    <flux:button type="button" wire:click="saveGenre" variant="primary">Guardar Cambios</flux:button>
                </div>
            </div>
        </div>
    </flux:modal>
</div>