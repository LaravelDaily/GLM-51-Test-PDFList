<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <flux:heading size="xl">Your Checklists</flux:heading>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($checklists as $checklist)
                <flux:card>
                    <flux:heading size="lg">{{ $checklist->title }}</flux:heading>
                    <flux:text class="mt-1">{{ $checklist->description }}</flux:text>

                    <div class="mt-2">
                        <flux:badge color="zinc">
                            {{ $checklist->sections->count() }} sections · {{ $checklist->sections->flatMap->items->count() }} items
                        </flux:badge>
                    </div>

                    <div class="mt-4">
                        <flux:button :href="route('checklists.show', $checklist)" wire:navigate variant="primary">
                            Open Checklist
                        </flux:button>
                    </div>
                </flux:card>
            @endforeach
        </div>
    </div>
</x-layouts::app>