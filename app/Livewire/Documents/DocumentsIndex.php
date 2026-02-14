<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Module;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentsIndex extends Component
{
    use WithPagination;

    #[Locked]
    public $id;

    public $sortBy = 'documents.created_at';
    public $sortDirection = 'desc';

    #[Url]
    public $documentTitle;

    #[Url]
    public array $documentType = [];

    #[Url]
    public array $semester = [];

    #[Url]
    public ?int $downloads = null;

    #[Url]
    public string $downloadsRelation = ">=";

    #[Url]
    public ?string $submissionDate = null;

    #[Url]
    public string $submissionDateRelation = ">=";

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
    {
        $documentsQuery = Document::query();

        if ($this->documentTitle) {
            $documentsQuery->where('documents.title', 'like', '%' . $this->documentTitle . '%');
        }

        if ($this->downloads) {
            $documentsQuery->where('documents.downloads', $this->downloadsRelation, $this->downloads);
        }

        if ($this->submissionDate) {
            $documentsQuery->where('documents.created_at', $this->submissionDateRelation, $this->submissionDate);
        }

        if (count($this->documentType) > 0) {
            $documentsQuery->where(function (Builder $doctypeQuery) {
                foreach ($this->documentType as $key => $doctype) {
                    if ($key === 0) {
                        $doctypeQuery->where('documents.document_type', $doctype);
                    } else {
                        $doctypeQuery->orWhere('documents.document_type', $doctype);
                    }
                }
            });
        }

        if (count($this->semester) > 0) {
            $documentsQuery->where(function (Builder $semesterQuery) {
                foreach ($this->semester as $key => $semester) {
                    if ($key === 0) {
                        $semesterQuery->where('documents.semester', $semester);
                    } else {
                        $semesterQuery->orWhere('documents.semester', $semester);
                    }
                }
            });
        }

        $documentsQuery->tap(fn ($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
            ->where('documents.module', $this->id)
            ->where('documents.rejected', false)
            ->join('document_types', 'document_types.id', '=', 'documents.document_type')
            ->join('files', 'files.document', '=', 'documents.id')
            ->join('semesters', 'semesters.id', '=', 'documents.semester')
            ->select(
                'documents.id',
                'documents.title',
                'semesters.title_de as semester_de',
                'semesters.title_en as semester_en',
                'files.mimetype',
                'documents.downloads',
                'documents.approved',
                'documents.created_at',
                'documents.updated_at',
                'document_types.title_de as doctype_de',
                'document_types.title_en as doctype_en',
            )
            ->withAvg('ratings', 'rating')
            ->withCount('ratings');

        $documents = $documentsQuery->paginate(10);

        $module = Module::where('modules.id', $this->id)
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->select(
                'modules.title',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en',
            )
            ->first();

        $doctypes = DocumentType::orderBy('title_de')->get();
        $semesters = Semester::orderBy('id', 'desc')->get();

        return view('livewire.documents.documents-index', [
            'documents' => $documents,
            'module' => $module,
            'doctypes' => $doctypes,
            'semesters' => $semesters,
        ]);
    }

    public function updating()
    {
        $this->resetPage();
    }

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }
}
