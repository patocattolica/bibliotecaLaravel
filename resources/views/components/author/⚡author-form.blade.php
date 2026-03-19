<?php

use Livewire\Component;
use App\Models\Author;
use Livewire\Attributes\Validate;

new class extends Component
{
    //
    #[Validate('required|string|max:255')]
    public string $name = '';
    #[Validate('required|string|max:255')]
    public string $nationality = '';
    #[Validate('required|date')]
    public string $birth_date = '';
    #[Validate('required|string')]
    public string $biography = '';

    public function saveAuthor()
    {
        $this->validate();
        Author::create([
            'name' => $this->name,
            'nationality' => $this->nationality,
            'birth_date' => $this->birth_date,
            'biography' => $this->biography,
        ]);
        $this->reset();
        $this->dispatch('author-created');
        Flux::modal('add-author')->close();
        $this->redirect(route('books.create'), navigate: true);
    }
};
?>

<div>
    <flux:modal.trigger name="add-author">
        <flux:button type="button" icon="plus">Agregar Autor</flux:button>
    </flux:modal.trigger>
    
    <flux:modal name="add-author" flyout variant="floating" class="md:w-lg">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Agregar Autor</flux:heading>
                <flux:text class="mt-2">Ingresa los datos del autor.</flux:text>
            </div>
            
            <div class="space-y-8 flex flex-col gap-6">
                <flux:input label="Nombre" wire:model="name" placeholder="Ej: Gabriel García Márquez" />
                <flux:input label="Nacionalidad" wire:model="nationality" placeholder="Ej: Colombiano" />
                <flux:input label="Fecha de Nacimiento" wire:model="birth_date" type="date" />
                <flux:textarea label="Biografía" wire:model="biography" placeholder="Escribe una breve biografía del autor..." rows="3" />
                
                <div class="flex">  
                    <flux:spacer />
                    <flux:button type="button" wire:click="saveAuthor" variant="primary">Guardar Cambios</flux:button>
                </div>
            </div>
        </div>
    </flux:modal>
</div>