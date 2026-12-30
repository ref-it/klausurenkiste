<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Module;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentsCheck extends Component
{
    #[Locked]
    public int $id;

    public string $title;

    public string $description;

    public int $module;

    public int $documentType;

    public float $credits;

    public bool $approved = false;

    public function mount(int $id): void
    {
        $this->id = $id;

        $document = Document::findOrFail($this->id);

        $this->title = $document->title;
        $this->description = $document->description;
        $this->module = (int) $document->module;
        $this->documentType = (int) $document->document_type;
        $this->credits = $document->credits;
    }

    public function render(): View
    {
        $document = Document::findOrFail($this->id);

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
        $user = User::where('id', $document->user)->first();

        return view('livewire.documents.documents-check', [
            'doctypes' => $doctypes,
            'modules' => $modules,
            'user' => $user,
            'created_at' => $document->created_at,
            'updated_at' => $document->updated_at,
        ]);
    }

    public function downloadDocument(): StreamedResponse
    {
        $document = Document::where('documents.id', $this->id)
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('files', 'files.document', '=', 'documents.id')
            ->select(
                'documents.title',
                'files.filename',
                'modules.title as module'
            )
            ->firstOrFail();

        $filename = Document::downloadName($document->module.'_'.$document->title);

        return Storage::download('documents/'.$document->filename, $filename);
    }

    public function approve(): void
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:50000',
            'module' => 'required|exists:modules,id',
            'documentType' => 'required|exists:document_types,id',
            'credits' => 'required|numeric|min:0',
        ]);

        DB::transaction(function (): void {
            $document = Document::lockForUpdate()->findOrFail($this->id);

            // Editors must not grant credits to themselves
            abort_if($document->user === auth()->id() && Gate::denies('admin'), 403);

            // "approved" is kept when a document is rejected later on, so
            // approving it again does not grant the credits twice.
            if (! $document->approved) {
                User::findOrFail($document->user)->increment('credits', $this->credits);
            }

            $document->update([
                'title' => $this->title,
                'description' => $this->description,
                'module' => $this->module,
                'document_type' => $this->documentType,
                'credits' => $this->credits,
                'approved' => true,
                'rejected' => false,
            ]);
        }, attempts: 3);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/review/new', navigate: true);
    }

    public function reject(): void
    {
        Document::where('id', $this->id)->update([
            'rejected' => true,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.documentRejected'));
        $this->redirect('/review/new', navigate: true);
    }
}
