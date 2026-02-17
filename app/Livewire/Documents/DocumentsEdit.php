<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\EditedDocument;
use App\Models\Module;
use App\Models\Semester;
use App\Models\User;
use Flux\Flux;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

class DocumentsEdit extends Component
{
    #[Locked]
    public $id;

    #[Validate('required')]
    public string $title = "";

    #[Validate('required')]
    public string $description = "";

    #[Validate('required')]
    public $module;

    #[Validate('required')]
    public $semester;

    #[Validate('required')]
    public $documentType;

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
    {
        $document = Document::where('id', $this->id)->first();

        if (!(
            $document->user === auth()->user()->id ||
            in_array(env('GROUP_ADMIN', 'admin'), json_decode(auth()->user()->groups)) ||
            count(array_intersect(explode(',', env('GROUP_EDITOR')), json_decode(auth()->user()->groups))) > 0
        )) {
            abort(403);
        }

        $this->title = $document->title;
        $this->description = $document->description;
        $this->module = $document->module;
        $this->semester = $document->semester;
        $this->documentType = $document->document_type;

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

    public function save()
    {
        EditedDocument::create([
            'document' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'module' => $this->module,
            'semester' => $this->semester,
            'document_type' => $this->documentType,
            'user' => auth()->user()->id,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/documents/' . $this->id, navigate: true);
    }
}
