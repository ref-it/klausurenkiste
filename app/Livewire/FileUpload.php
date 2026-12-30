<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\File;
use App\Models\Module;
use App\Models\Semester;
use App\Support\FileMetadata;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class FileUpload extends Component
{
    use WithFileUploads;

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

    #[Validate('required|file|mimes:pdf,jpeg,png')]
    public ?TemporaryUploadedFile $file = null;

    #[Validate('required|numeric|min:0')]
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
        $this->storeWithoutMetadata($this->file, $filename);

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

    private function storeWithoutMetadata(TemporaryUploadedFile $file, string $filename): void
    {
        // exiftool needs a local file whose extension matches its content
        $path = sys_get_temp_dir().'/'.$filename;

        try {
            file_put_contents($path, $file->readStream());
            FileMetadata::strip($path);
            Storage::putFileAs('documents', $path, $filename);
        } finally {
            \Illuminate\Support\Facades\File::delete($path);
        }
    }
}
