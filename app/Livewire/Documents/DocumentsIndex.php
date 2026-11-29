<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Module;
use App\Models\Semester;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentsIndex extends Component
{
    use WithPagination;

    #[Locked]
    public int $id;

    public string $sortBy = 'documents.created_at';

    public string $sortDirection = 'desc';

    #[Url]
    public ?string $documentTitle = null;

    /** @var array<int, string> */
    #[Url]
    public array $documentType = [];

    /** @var array<int, string> */
    #[Url]
    public array $semester = [];

    #[Url]
    public ?int $downloads = null;

    #[Url]
    public string $downloadsRelation = '>=';

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function render(): View
    {
        $documentsQuery = Document::query();

        if ($this->documentTitle) {
            $documentsQuery->where('documents.title', 'like', '%'.$this->documentTitle.'%');
        }

        if ($this->downloads) {
            $documentsQuery->where('documents.downloads', $this->downloadsRelation, $this->downloads);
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

        $documentsQuery->tap(fn ($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection === 'desc' ? 'desc' : 'asc') : $query)
            ->where('documents.module', $this->id)
            ->where('documents.rejected', false)
            ->where('documents.hidden', false)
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

        $documentsTotal = Document::where('documents.module', $this->id)
            ->where('documents.rejected', false)
            ->where('documents.hidden', false)->count();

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
            'documentsTotal' => $documentsTotal,
            'module' => $module,
            'doctypes' => $doctypes,
            'semesters' => $semesters,
        ]);
    }

    public function updating(): void
    {
        $this->resetPage();
    }

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }
}
