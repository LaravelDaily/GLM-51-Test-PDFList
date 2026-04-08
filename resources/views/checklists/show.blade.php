<x-layouts::app :title="$checklist->title">
    @livewire('checklist-show', ['checklist' => $checklist])
</x-layouts::app>