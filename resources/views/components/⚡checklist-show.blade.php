<?php

use App\Models\Answer;
use App\Models\Checklist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    public Checklist $checklist;

    /** @var array<int, array{response: string, note: string}> */
    public array $answers = [];

    public bool $isCompleted = false;

    public function mount(Checklist $checklist): void
    {
        $this->checklist = $checklist->load('sections.items');

        $user = Auth::user();

        $this->isCompleted = $checklist->isCompletedBy($user);

        // Load existing answers
        $existingAnswers = Answer::where('user_id', $user->id)
            ->whereIn('item_id', $checklist->sections->flatMap->items->pluck('id'))
            ->get()
            ->keyBy('item_id');

        foreach ($checklist->sections->flatMap->items as $item) {
            $existing = $existingAnswers->get($item->id);
            $this->answers[$item->id] = [
                'response' => $existing?->response ?? '',
                'note' => $existing?->note ?? '',
            ];
        }
    }

    #[Computed]
    public function answeredCount(): int
    {
        return collect($this->answers)->filter(fn ($a) => ! empty($a['response']))->count();
    }

    #[Computed]
    public function totalItems(): int
    {
        return $this->checklist->sections->flatMap->items->count();
    }

    public function save(): void
    {
        if ($this->isCompleted) {
            return;
        }

        $this->saveAnswers();

        session()->flash('status', 'Progress saved.');
    }

    public function complete(): void
    {
        if ($this->isCompleted) {
            return;
        }

        // Validate all items have responses
        $allAnswered = collect($this->answers)->every(fn ($a) => ! empty($a['response']));

        if (! $allAnswered) {
            session()->flash('error', 'Please answer all items before completing the checklist.');

            return;
        }

        $this->saveAnswers();

        // Mark as completed
        $this->checklist->users()->syncWithoutDetaching([
            Auth::id() => ['completed_at' => now()],
        ]);

        $this->isCompleted = true;

        session()->flash('status', 'Checklist completed! You can now generate a PDF report.');
    }

    public function downloadPdf(): mixed
    {
        $checklist = $this->checklist->load('sections.items');
        $user = Auth::user();
        $answers = Answer::where('user_id', $user->id)
            ->whereIn('item_id', $checklist->sections->flatMap->items->pluck('id'))
            ->get()
            ->keyBy('item_id');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.checklist', [
            'checklist' => $checklist,
            'answers' => $answers,
            'user' => $user,
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            Str::slug($checklist->title).'-report.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }

    private function saveAnswers(): void
    {
        $userId = Auth::id();

        foreach ($this->answers as $itemId => $data) {
            if (empty($data['response'])) {
                continue;
            }

            Answer::updateOrCreate(
                ['user_id' => $userId, 'item_id' => $itemId],
                ['response' => $data['response'], 'note' => $data['note'] ?? ''],
            );
        }
    }
};

?>

<div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">{{ $checklist->title }}</flux:heading>
                <flux:text>{{ $checklist->description }}</flux:text>
            </div>
            <flux:badge :color="$isCompleted ? 'green' : 'zinc'">
                @if($isCompleted)
                    Completed
                @else
                    {{ $this->answeredCount }} / {{ $this->totalItems }} answered
                @endif
            </flux:badge>
        </div>

        @foreach($checklist->sections as $section)
            <flux:card>
                <flux:heading size="lg">{{ $section->title }}</flux:heading>

                <div class="flex flex-col gap-6 mt-4">
                    @foreach($section->items as $item)
                        @php
                            $answer = $answers[$item->id] ?? ['response' => '', 'note' => ''];
                        @endphp

                        <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-4">
                            <flux:heading size="md">{{ $item->title }}</flux:heading>
                            <flux:text class="mt-1">{{ $item->description }}</flux:text>

                            @if($item->example)
                                <div class="mt-2 rounded bg-zinc-100 dark:bg-zinc-800 p-3">
                                    <flux:text size="sm">
                                        <span class="font-semibold">Example:</span> {{ $item->example }}
                                    </flux:text>
                                </div>
                            @endif

                            <div class="mt-4">
                                <flux:select
                                    wire:model="answers.{{ $item->id }}.response"
                                    :disabled="$isCompleted"
                                    label="Your Answer"
                                    placeholder="Select an answer..."
                                >
                                    <flux:select.option value="yes">Yes</flux:select.option>
                                    <flux:select.option value="partially">Partially</flux:select.option>
                                    <flux:select.option value="no">No</flux:select.option>
                                </flux:select>
                            </div>

                            <div class="mt-3">
                                <flux:textarea
                                    wire:model="answers.{{ $item->id }}.note"
                                    label="Note (optional)"
                                    placeholder="Add any additional notes..."
                                    :disabled="$isCompleted"
                                    rows="2"
                                />
                            </div>
                        </div>
                    @endforeach
                </div>
            </flux:card>
        @endforeach

        @if(!$isCompleted)
            <div class="flex items-center gap-4">
                <flux:button wire:click="save" variant="outline">
                    Save Progress
                </flux:button>

                <flux:button wire:click="complete" variant="primary">
                    Complete Checklist
                </flux:button>
            </div>
        @else
            <div class="flex items-center gap-4">
                <flux:button wire:click="downloadPdf" variant="primary">
                    Download PDF Report
                </flux:button>
            </div>
        @endif
    </div>
