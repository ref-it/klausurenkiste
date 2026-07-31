<?php

use App\Livewire\Admin\DocumentTypes;
use App\Livewire\Admin\DocumentTypesAdd;
use App\Livewire\Admin\DocumentTypesEdit;
use App\Livewire\Admin\Faculties;
use App\Livewire\Admin\FacultiesAdd;
use App\Livewire\Admin\FacultiesEdit;
use App\Livewire\Admin\Modules;
use App\Livewire\Admin\ModulesAdd;
use App\Livewire\Admin\ModulesEdit;
use App\Livewire\Admin\Semesters;
use App\Livewire\Admin\SemestersAdd;
use App\Livewire\Admin\SemestersEdit;
use App\Livewire\Admin\Users;
use App\Livewire\Admin\UsersEdit;
use App\Livewire\Documents\DocumentsCheck;
use App\Livewire\Documents\DocumentsCheckChanges;
use App\Livewire\Documents\DocumentsCheckChangesOverview;
use App\Livewire\Documents\DocumentsCheckOverview;
use App\Livewire\Documents\DocumentsCheckRejected;
use App\Livewire\Documents\DocumentsEdit;
use App\Livewire\Documents\DocumentsIndex;
use App\Livewire\Documents\DocumentsView;
use App\Livewire\Documents\ModulesIndex;
use App\Livewire\Documents\MyDocuments;
use App\Livewire\Documents\MyPendingChanges;
use App\Livewire\Documents\UnlockedDocuments;
use App\Livewire\FileUpload;
use App\Livewire\Profile;
use Illuminate\Support\Facades\Route;

$availableLanguages = Config::get('app.available_locales');
$lang = Request::getPreferredLanguage($availableLanguages);
if ($lang) {
    Config::set('app.locale', $lang);
}

Route::middleware(['auth'])->group(function () {
    Route::get('/', fn () => to_route('profile'))->name('home');

    Route::get('/profile', Profile::class)->name('profile');
    Route::get('/modules', ModulesIndex::class)->name('modules.index')->can('student');
    Route::get('/modules/{id}', DocumentsIndex::class)->name('modules.documents')->can('student');
    Route::get('/review/new', DocumentsCheckOverview::class)->name('review.new')->can('editor');
    Route::get('/review/edited', DocumentsCheckChangesOverview::class)->name('review.edited')->can('editor');
    Route::get('/review/rejected', DocumentsCheckRejected::class)->name('review.rejected')->can('editor');
    Route::get('/profile/documents/my', MyDocuments::class)->name('documents.my');
    Route::get('/profile/documents/my/changes', MyPendingChanges::class)->name('documents.my-pending-changes');
    Route::get('/profile/documents/unlocked', UnlockedDocuments::class)->name('documents.unlocked');
    Route::get('/documents/{id}', DocumentsView::class)->name('documents.view')->can('student');
    Route::get('/documents/{id}/check', DocumentsCheck::class)->name('documents.check')->can('editor');
    Route::get('/documents/{id}/check-changes', DocumentsCheckChanges::class)->name('documents.check-changes')->can('editor');
    Route::get('/documents/{id}/edit', DocumentsEdit::class)->name('documents.edit');
    Route::get('/upload', FileUpload::class)->name('file-upload');

    Route::get('/admin/users', Users::class)->name('admin.users')->can('admin');
    Route::get('/admin/users/{id}/edit', UsersEdit::class)->name('admin.users.edit')->can('admin');
    Route::get('/admin/document-types', DocumentTypes::class)->name('admin.doctypes')->can('admin');
    Route::get('/admin/document-types/add', DocumentTypesAdd::class)->name('admin.doctypes.add')->can('admin');
    Route::get('/admin/document-types/{id}/edit', DocumentTypesEdit::class)->name('admin.doctypes.edit')->can('admin');
    Route::get('/admin/faculties', Faculties::class)->name('admin.faculties')->can('admin');
    Route::get('/admin/faculties/add', FacultiesAdd::class)->name('admin.faculties.add')->can('admin');
    Route::get('/admin/faculties/{id}/edit', FacultiesEdit::class)->name('admin.faculties.edit')->can('admin');
    Route::get('/admin/modules', Modules::class)->name('admin.modules')->can('admin');
    Route::get('/admin/modules/add', ModulesAdd::class)->name('admin.modules.add')->can('admin');
    Route::get('/admin/modules/{id}/edit', ModulesEdit::class)->name('admin.modules.edit')->can('admin');
    Route::get('/admin/semesters', Semesters::class)->name('admin.semesters')->can('admin');
    Route::get('/admin/semesters/add', SemestersAdd::class)->name('admin.semesters.add')->can('admin');
    Route::get('/admin/semesters/{id}/edit', SemestersEdit::class)->name('admin.semesters.edit')->can('admin');
});

Route::get('/imprint', fn () => redirect(config('app.imprint_url')))->name('imprint');

Route::get('/privacy', fn () => redirect(config('app.privacy_url')))->name('privacy');

Route::get('/accessibility', fn () => redirect(config('app.accessibility_url')))->name('accessibility');

Route::get('/source-code', fn () => redirect(config('app.source_code_url')))->name('source-code');

Route::get('/contributors', fn () => redirect(config('app.contributors_url')))->name('contributors');

Route::get('/translate', fn () => redirect(config('app.translate_url')))->name('translate');

require __DIR__.'/auth.php';
