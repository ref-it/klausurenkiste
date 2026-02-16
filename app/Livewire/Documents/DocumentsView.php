<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\Rating;
use App\Models\UnlockedDocument;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;

class DocumentsView extends Component
{
    #[Locked]
    public $id;

    public $rating;

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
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

        if (!$document || (!$document->approved && $document->user !== auth()->user()->id)) {
            abort(404);
        }

        $document->description = strip_tags($document->description, '<p><br><ul><ol><li><a><strong><em><u><s><sup><sub>');
        
        $unlocked = false;
        $unlockedCount = UnlockedDocument::where('document', $this->id)->where('user', auth()->user()->id)->count();
        if ($unlockedCount > 0) {
            $unlocked = true;
        }

        $hasRated = true;
        $ratingsCount = Rating::where('document', $this->id)->where('user', auth()->user()->id)->count();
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

    public function unlockDocument()
    {
        $user = User::where('id', auth()->user()->id)->first();
        $document = Document::select('credits', 'downloads')->where('documents.id', $this->id)->first();

        if ($user->credits >= $document->credits) {
            UnlockedDocument::create([
                'document' => $this->id,
                'user' => auth()->user()->id,
            ]);
            $user->update([
                'credits' => $user->credits - $document->credits,
            ]);
            $document->update([
                'downloads' => $document->downloads + 1,
            ]);
        }
    }

    public function downloadDocument()
    {
        $unlockedCount = UnlockedDocument::where('document', $this->id)->where('user', auth()->user()->id)->count();
        $document = Document::where('documents.id', $this->id)
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('files', 'files.document', '=', 'documents.id')
            ->select(
                'documents.title',
                'documents.user',
                'files.filename',
                'modules.title as module'
            )
            ->first();

        if ($unlockedCount > 0 || auth()->user()->id === $document->user || auth()->user()->can('editor')) {
            $filename = str_replace(' ', '-', mb_strtolower($document->module . '_' . $document->title));
            return Storage::download('documents/' . $document->filename, $filename);
        } else {
            // TODO Toast Error
        }
    }

    public function sendRating()
    {
        $document = Document::select('user')->where('documents.id', $this->id)->first();
        if ($document->user != auth()->user()->id) {
            Rating::create([
                'document' => $this->id,
                'rating' => $this->rating,
                'user' => auth()->user()->id,
            ]);

            $user = User::where('id', auth()->user()->id)->first();
            $user->update([
                'credits' => $user->credits + 0.1,
            ]);

            if ($this->rating >= 3) {
                $creator = User::where('id', $document->user)->first();
                $creator->update([
                    'credits' => $creator->credits + 0.2,
                ]);
            }
        }
    }
}
