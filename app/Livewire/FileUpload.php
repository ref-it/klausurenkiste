<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\File;
use App\Models\Module;
use App\Models\Semester;
use Flux\Flux;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class FileUpload extends Component
{
    use WithFileUploads;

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

    #[Validate('required|file|mimes:pdf,jpeg,png')]
    public $file;

    #[Validate('required|numeric')]
    public float $credits = 1;

    #[Validate('accepted')]
    public bool $terms = false;

    public function render()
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

    public function updateCredits() {
        if ($this->documentType) {
            $doctype = DocumentType::where('id', $this->documentType)->first();
            $this->credits = (float) $doctype->default_credits;
        } else {
            $this->credits = 1;
        }
    }

    public function removeFile()
    {
        $this->file->delete();
        $this->file = null;
    }

    public function save()
    {
        $this->validate();

        $mimetype = $this->file->getMimeType();

        $filename = Str::uuid();
        if ($mimetype === "application/pdf") {
            $filename = $filename . ".pdf";
        } elseif ($mimetype === "image/jpeg") {
            $filename = $filename . ".jpg";
        } elseif ($mimetype === "image/png") {
            $filename = $filename . ".png";
        }
        $this->file->storeAs('documents', $filename);

        $document = Document::create([
            'title' => $this->title,
            'description' => $this->description,
            'module' => (int) $this->module,
            'semester' => (int) $this->semester,
            'document_type' => (int) $this->documentType,
            'credits' => (float) $this->credits,
            'user' => Auth::id(),
        ]);

        File::create([
            'document' => $document->id,
            'filename' => $filename,
            'mimetype' => $mimetype,
        ]);

        // Toast
        return $this->redirect('/');
    }
}
