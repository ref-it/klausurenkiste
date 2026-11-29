<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\File;
use App\Models\Module;
use App\Models\Semester;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class FileUpload extends Component
{
    use WithFileUploads;

    #[Validate('required')]
    public string $title = '';

    #[Validate('required')]
    public string $description = '';

    #[Validate('required')]
    public int|string|null $module = null;

    #[Validate('required')]
    public int|string|null $semester = null;

    #[Validate('required')]
    public int|string|null $documentType = null;

    #[Validate('required|file|mimes:pdf,jpeg,png')]
    public ?TemporaryUploadedFile $file = null;

    #[Validate('required|numeric')]
    public float $credits = 1;

    #[Validate('accepted')]
    public bool $terms = false;

    public function render(): View
    {
        if (App::isLocale('en')) {
            $doctypes = DocumentType::orderBy('title_en')->get();
        } else {
            $doctypes = DocumentType::orderBy('title_de')->get();
        }

        $modules = Module::orderBy('modules.title')
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->select(
                'modules.id',
                'modules.title',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en',
            )
            ->get();
        $semesters = Semester::orderBy('id', 'desc')->get();

        return view('livewire.file-upload', [
            'doctypes' => $doctypes,
            'modules' => $modules,
            'semesters' => $semesters,
        ]);
    }

    public function updateCredits(): void
    {
        if ($this->documentType) {
            $doctype = DocumentType::findOrFail($this->documentType);
            $this->credits = (float) $doctype->default_credits;
        } else {
            $this->credits = 1;
        }
    }

    public function removeFile(): void
    {
        $this->file?->delete();
        $this->file = null;
    }

    public function save(): void
    {
        $this->validate();

        if (! $this->file instanceof TemporaryUploadedFile) {
            return;
        }

        $mimetype = $this->file->getMimeType();

        $filename = Str::uuid();
        if ($mimetype === 'application/pdf') {
            $filename .= '.pdf';
        } elseif ($mimetype === 'image/jpeg') {
            $filename .= '.jpg';
        } elseif ($mimetype === 'image/png') {
            $filename .= '.png';
        }
        $this->file->storeAs('documents', $filename);

        $document = Document::create([
            'title' => $this->title,
            'description' => $this->description,
            'module' => (int) $this->module,
            'semester' => (int) $this->semester,
            'document_type' => (int) $this->documentType,
            'credits' => $this->credits,
            'user' => Auth::id(),
        ]);

        File::create([
            'document' => $document->id,
            'filename' => $filename,
            'mimetype' => $mimetype,
        ]);

        // Toast
        $this->redirect('/');
    }
}
