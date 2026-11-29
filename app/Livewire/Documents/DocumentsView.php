<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\Rating;
use App\Models\UnlockedDocument;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentsView extends Component
{
    #[Locked]
    public int $id;

    public int|string|null $rating = null;

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function render(): View
    {
        $document = Document::where('documents.id', $this->id)
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('document_types', 'document_types.id', '=', 'documents.document_type')
            ->join('semesters', 'semesters.id', '=', 'documents.semester')
            ->select(
                'documents.id',
                'documents.title',
                'documents.description',
                'documents.credits',
                'documents.user',
                'documents.approved',
                'documents.created_at',
                'modules.id as module_id',
                'modules.title as module',
                'semesters.title_de as semester_de',
                'semesters.title_en as semester_en',
                'document_types.title_de as doctype_de',
                'document_types.title_en as doctype_en',
            )
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->first();

        abort_if(! $document || (! $document->approved && $document->user !== auth()->id()), 404);

        $document->description = strip_tags($document->description, '<p><br><ul><ol><li><a><strong><em><u><s><sup><sub>');

        $unlocked = false;
        $unlockedCount = UnlockedDocument::where('document', $this->id)->where('user', auth()->id())->count();
        if ($unlockedCount > 0) {
            $unlocked = true;
        }

        $hasRated = true;
        $ratingsCount = Rating::where('document', $this->id)->where('user', auth()->id())->count();
        if ($ratingsCount === 0) {
            $hasRated = false;
        }

        $user = User::where('id', $document->user)->where('visibility_public', true)
            ->select('name')
            ->first();

        return view('livewire.documents.documents-view', [
            'document' => $document,
            'user' => $user,
            'unlocked' => $unlocked,
            'hasRated' => $hasRated,
        ]);
    }

    public function unlockDocument(): void
    {
        $user = User::findOrFail(auth()->id());
        $document = Document::select('id', 'credits', 'downloads')->findOrFail($this->id);

        if ($user->credits >= $document->credits) {
            UnlockedDocument::create([
                'document' => $this->id,
                'user' => auth()->id(),
            ]);
            $user->update([
                'credits' => $user->credits - $document->credits,
            ]);
            $document->update([
                'downloads' => $document->downloads + 1,
            ]);
        }
    }

    public function downloadDocument(): ?StreamedResponse
    {
        $unlockedCount = UnlockedDocument::where('document', $this->id)->where('user', auth()->id())->count();
        $document = Document::where('documents.id', $this->id)
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('files', 'files.document', '=', 'documents.id')
            ->select(
                'documents.title',
                'documents.user',
                'files.filename',
                'modules.title as module'
            )
            ->firstOrFail();

        if ($unlockedCount > 0 || auth()->id() === $document->user || Gate::allows('editor')) {
            $filename = str_replace(' ', '-', mb_strtolower($document->module.'_'.$document->title));

            return Storage::download('documents/'.$document->filename, $filename);
        }

        // TODO Toast Error
        return null;
    }

    public function sendRating(): void
    {
        $document = Document::select('user')->findOrFail($this->id);
        if ($document->user != auth()->id()) {
            Rating::create([
                'document' => $this->id,
                'rating' => $this->rating,
                'user' => auth()->id(),
            ]);

            $user = User::findOrFail(auth()->id());
            $user->update([
                'credits' => $user->credits + 0.1,
            ]);

            if ($this->rating >= 3) {
                $creator = User::findOrFail($document->user);
                $creator->update([
                    'credits' => $creator->credits + 0.2,
                ]);
            }
        }
    }
}
