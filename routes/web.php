<?php

use App\Models\Checklist;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        $checklists = Checklist::with('sections.items')->orderBy('title')->get();

        return view('dashboard', compact('checklists'));
    })->name('dashboard');

    Route::get('checklists/{checklist}', function (Checklist $checklist) {
        return view('checklists.show', compact('checklist'));
    })->name('checklists.show');
});

require __DIR__.'/settings.php';
