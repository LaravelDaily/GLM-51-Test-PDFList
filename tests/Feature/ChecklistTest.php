<?php

use App\Models\Answer;
use App\Models\Checklist;
use App\Models\Item;
use App\Models\Section;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();

    $this->checklist = Checklist::create([
        'title' => 'Test Checklist',
        'description' => 'A test checklist.',
    ]);

    $this->section = Section::create([
        'checklist_id' => $this->checklist->id,
        'title' => 'Test Section',
        'sort_order' => 1,
    ]);

    $this->item1 = Item::create([
        'section_id' => $this->section->id,
        'title' => 'Item 1',
        'description' => 'First item description.',
        'example' => 'First example.',
        'sort_order' => 1,
    ]);

    $this->item2 = Item::create([
        'section_id' => $this->section->id,
        'title' => 'Item 2',
        'description' => 'Second item description.',
        'example' => null,
        'sort_order' => 2,
    ]);
});

test('guests cannot view checklist page', function () {
    $response = $this->get(route('checklists.show', $this->checklist));
    $response->assertRedirect(route('login'));
});

test('authenticated users can view checklist page', function () {
    $response = $this->actingAs($this->user)->get(route('checklists.show', $this->checklist));
    $response->assertOk();
    $response->assertSee($this->checklist->title);
    $response->assertSee($this->section->title);
    $response->assertSee($this->item1->title);
    $response->assertSee($this->item2->title);
});

test('dashboard shows checklists', function () {
    $response = $this->actingAs($this->user)->get(route('dashboard'));
    $response->assertOk();
    $response->assertSee($this->checklist->title);
});

test('user can save progress', function () {
    $this->actingAs($this->user);

    Livewire::test('checklist-show', ['checklist' => $this->checklist])
        ->set("answers.{$this->item1->id}.response", 'yes')
        ->set("answers.{$this->item1->id}.note", 'Some note')
        ->call('save')
        ->assertOk();

    $this->assertDatabaseHas('answers', [
        'user_id' => $this->user->id,
        'item_id' => $this->item1->id,
        'response' => 'yes',
        'note' => 'Some note',
    ]);
});

test('user can complete checklist after answering all items', function () {
    $this->actingAs($this->user);

    Livewire::test('checklist-show', ['checklist' => $this->checklist])
        ->set("answers.{$this->item1->id}.response", 'yes')
        ->set("answers.{$this->item2->id}.response", 'no')
        ->call('complete')
        ->assertOk();

    $this->assertDatabaseHas('checklist_user', [
        'user_id' => $this->user->id,
        'checklist_id' => $this->checklist->id,
    ]);

    expect($this->checklist->isCompletedBy($this->user))->toBeTrue();
});

test('user cannot complete checklist without answering all items', function () {
    $this->actingAs($this->user);

    Livewire::test('checklist-show', ['checklist' => $this->checklist])
        ->set("answers.{$this->item1->id}.response", 'yes')
        ->call('complete')
        ->assertOk();

    expect($this->checklist->isCompletedBy($this->user))->toBeFalse();
});

test('answers become read-only after completion', function () {
    $this->actingAs($this->user);

    // Complete the checklist first
    $this->checklist->users()->attach($this->user->id, ['completed_at' => now()]);

    $component = Livewire::test('checklist-show', ['checklist' => $this->checklist]);

    expect($component->get('isCompleted'))->toBeTrue();
});

test('user can resume checklist where they left off', function () {
    $this->actingAs($this->user);

    // Save an answer
    Answer::create([
        'user_id' => $this->user->id,
        'item_id' => $this->item1->id,
        'response' => 'partially',
        'note' => 'Existing note',
    ]);

    $component = Livewire::test('checklist-show', ['checklist' => $this->checklist]);

    expect($component->get("answers.{$this->item1->id}.response"))->toBe('partially');
    expect($component->get("answers.{$this->item1->id}.note"))->toBe('Existing note');
    expect($component->get("answers.{$this->item2->id}.response"))->toBe('');
});

test('completed user can download pdf', function () {
    $this->actingAs($this->user);

    // Set up answers and complete
    Answer::create([
        'user_id' => $this->user->id,
        'item_id' => $this->item1->id,
        'response' => 'yes',
        'note' => '',
    ]);
    Answer::create([
        'user_id' => $this->user->id,
        'item_id' => $this->item2->id,
        'response' => 'no',
        'note' => 'A note',
    ]);
    $this->checklist->users()->attach($this->user->id, ['completed_at' => now()]);

    $component = Livewire::test('checklist-show', ['checklist' => $this->checklist]);

    $component->call('downloadPdf')->assertOk();
});

test('checklist model relationships work', function () {
    expect($this->checklist->sections)->toHaveCount(1);
    expect($this->checklist->sections->first()->items)->toHaveCount(2);
    expect($this->section->checklist->id)->toBe($this->checklist->id);
    expect($this->item1->section->id)->toBe($this->section->id);
});

test('answer model relationships work', function () {
    $answer = Answer::create([
        'user_id' => $this->user->id,
        'item_id' => $this->item1->id,
        'response' => 'yes',
        'note' => 'Test note',
    ]);

    expect($answer->user->id)->toBe($this->user->id);
    expect($answer->item->id)->toBe($this->item1->id);
    expect($this->user->answers)->toHaveCount(1);
});
