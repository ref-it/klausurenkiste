<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\UnlockedDocument;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Profile extends Component
{
    public bool $visibility = false;

    public function render(): View
    {
        $user = User::findOrFail(Auth::id());
        $this->visibility = $user->visibility_public;

        $documents = Document::where('user', $user->id)->withAvg('ratings', 'rating')->withCount('ratings')->get();
        $documentsCount = $documents->count();

        $unlockedDocumentsCount = UnlockedDocument::where('user', $user->id)->count();

        $allRatings = [];
        if ($documentsCount > 0) {
            foreach ($documents as $document) {
                if ($document->ratings_count > 0) {
                    $allRatings[] = $document->ratings_avg_rating;
                }
            }
        }

        $averageRating = -1;
        if (count($allRatings) > 0) {
            $averageRating = array_sum($allRatings) / count($allRatings);
        }

        return view('livewire.profile', [
            'user' => $user,
            'documents' => $documents,
            'documentsCount' => $documentsCount,
            'unlockedDocumentsCount' => $unlockedDocumentsCount,
            'averageRating' => $averageRating,
        ]);
    }

    public function setVisibility(): void
    {
        User::where('id', Auth::id())->update([
            'visibility_public' => $this->visibility,
        ]);
    }
}
