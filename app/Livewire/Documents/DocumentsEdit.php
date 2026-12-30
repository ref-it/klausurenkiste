<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\EditedDocument;
use App\Models\Module;
use App\Models\Semester;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

class DocumentsEdit extends Component
{
    #[Locked]
    public int $id;

    #[Locked]
    public bool $hasPendingChange = false;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('required|string|max:50000')]
    public string $description = '';

    #[Validate('required|exists:modules,id')]
    public int|string|null $module = null;

    #[Validate('required|exists:semesters,id')]
    public int|string|null $semester = null;

    #[Validate('required|exists:document_types,id')]
    public int|string|null $documentType = null;

    public function mount(int $id): void
    {
        $this->id = $id;

        $document = $this->authorizedDocument();

        // Continue with the user's own change if it has not been reviewed yet
        $source = EditedDocument::query()->pending()->where('document', $id)->where('user', auth()->id())->latest('id')->first() ?? $document;

        $this->hasPendingChange = $source instanceof EditedDocument;
        $this->title = $source->title;
        $this->description = $source->description;
        $this->module = $source->module;
        $this->semester = $source->semester;
        $this->documentType = $source->document_type;
    }

    public function render(): View
    {
        $document = $this->authorizedDocument();

        $modules = Module::orderBy('modules.title')
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->select(
                'modules.id',
                'modules.title',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en',
            )
            ->get();

        $doctypes = DocumentType::get();
        $semesters = Semester::get();
        $user = User::where('id', $document->user)->first();

        return view('livewire.documents.documents-edit', [
            'created_at' => $document->created_at,
            'updated_at' => $document->updated_at,
            'modules' => $modules,
            'semesters' => $semesters,
            'doctypes' => $doctypes,
            'user' => $user,
        ]);
    }

    public function save(): void
    {
        $this->authorizedDocument();
        $this->validate();

        DB::transaction(function (): void {
            // Also clears the result of an earlier review.
            // Replace instead of update: the new ID keeps an editor from
            // approving content that changed while they were reviewing it.
            EditedDocument::where('document', $this->id)->where('user', auth()->id())->delete();

            EditedDocument::create([
                'document' => $this->id,
                'title' => $this->title,
                'description' => $this->description,
                'module' => $this->module,
                'semester' => $this->semester,
                'document_type' => $this->documentType,
                'user' => auth()->id(),
            ]);
        });

        Flux::toast(variant: 'success', text: trans('documents.changesSubmitted'));
        $this->redirect('/profile/documents/my/changes', navigate: true);
    }

    private function authorizedDocument(): Document
    {
        $document = Document::findOrFail($this->id);

        abort_unless($document->user === auth()->id() || Gate::allows('editor'), 403);

        return $document;
    }
}
