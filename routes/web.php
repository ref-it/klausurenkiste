<?php

use Illuminate\Support\Facades\Route;

$availableLanguages = Config::get('app.available_locales');
$lang = Request::getPreferredLanguage($availableLanguages);
if ($lang) Config::set('app.locale', $lang);

Route::middleware(['auth'])->group(function () {
    Route::get('/', function() {
        return redirect()->route('profile');
    })->name('home');

    Route::get('/profile', \App\Livewire\Profile::class)->name('profile');
    Route::get('/modules', \App\Livewire\Documents\ModulesIndex::class)->name('modules.index')->can('student');
    Route::get('/modules/{id}', \App\Livewire\Documents\DocumentsIndex::class)->name('modules.documents')->can('student');
    Route::get('/review/new', \App\Livewire\Documents\DocumentsCheckOverview::class)->name('review.new')->can('editor');
    Route::get('/review/edited', \App\Livewire\Documents\DocumentsCheckChangesOverview::class)->name('review.edited')->can('editor');
    Route::get('/review/rejected', \App\Livewire\Documents\DocumentsCheckRejected::class)->name('review.rejected')->can('editor');
    Route::get('/profile/documents/my', \App\Livewire\Documents\MyDocuments::class)->name('documents.my');
    Route::get('/profile/documents/my/changes', \App\Livewire\Documents\MyPendingChanges::class)->name('documents.my-pending-changes');
    Route::get('/profile/documents/unlocked', \App\Livewire\Documents\UnlockedDocuments::class)->name('documents.unlocked');
    Route::get('/documents/{id}', \App\Livewire\Documents\DocumentsView::class)->name('documents.view')->can('student');
    Route::get('/documents/{id}/check', \App\Livewire\Documents\DocumentsCheck::class)->name('documents.check')->can('editor');
    Route::get('/documents/{id}/check-changes', \App\Livewire\Documents\DocumentsCheckChanges::class)->name('documents.check-changes')->can('editor');
    Route::get('/documents/{id}/edit', \App\Livewire\Documents\DocumentsEdit::class)->name('documents.edit');
    Route::get('/upload', \App\Livewire\FileUpload::class)->name('file-upload');

    Route::get('/admin/users', \App\Livewire\Admin\Users::class)->name('admin.users')->can('admin');
    Route::get('/admin/users/{id}/edit', \App\Livewire\Admin\UsersEdit::class)->name('admin.users.edit')->can('admin');
    Route::get('/admin/document-types', \App\Livewire\Admin\DocumentTypes::class)->name('admin.doctypes')->can('admin');
    Route::get('/admin/document-types/add', \App\Livewire\Admin\DocumentTypesAdd::class)->name('admin.doctypes.add')->can('admin');
    Route::get('/admin/document-types/{id}/edit', \App\Livewire\Admin\DocumentTypesEdit::class)->name('admin.doctypes.edit')->can('admin');
    Route::get('/admin/faculties', \App\Livewire\Admin\Faculties::class)->name('admin.faculties')->can('admin');
    Route::get('/admin/faculties/add', \App\Livewire\Admin\FacultiesAdd::class)->name('admin.faculties.add')->can('admin');
    Route::get('/admin/faculties/{id}/edit', \App\Livewire\Admin\FacultiesEdit::class)->name('admin.faculties.edit')->can('admin');
    Route::get('/admin/modules', \App\Livewire\Admin\Modules::class)->name('admin.modules')->can('admin');
    Route::get('/admin/modules/add', \App\Livewire\Admin\ModulesAdd::class)->name('admin.modules.add')->can('admin');
    Route::get('/admin/modules/{id}/edit', \App\Livewire\Admin\ModulesEdit::class)->name('admin.modules.edit')->can('admin');
    Route::get('/admin/semesters', \App\Livewire\Admin\Semesters::class)->name('admin.semesters')->can('admin');
    Route::get('/admin/semesters/add', \App\Livewire\Admin\SemestersAdd::class)->name('admin.semesters.add')->can('admin');
    Route::get('/admin/semesters/{id}/edit', \App\Livewire\Admin\SemestersEdit::class)->name('admin.semesters.edit')->can('admin');
});

Route::get('/imprint', function (){
    return redirect(config('app.imprint_url'));
})->name('imprint');

Route::get('/privacy', function (){
    return redirect(config('app.privacy_url'));
})->name('privacy');

Route::get('/accessibility', function (){
    return redirect(config('app.accessibility_url'));
})->name('accessibility');

Route::get('/source-code', function (){
    return redirect(config('app.source_code_url'));
})->name('source-code');

Route::get('/contributors', function (){
    return redirect(config('app.contributors_url'));
})->name('contributors');

Route::get('/translate', function (){
    return redirect(config('app.translate_url'));
})->name('translate');


require __DIR__.'/auth.php';
