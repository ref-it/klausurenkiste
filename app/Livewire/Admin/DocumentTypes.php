<?php

namespace App\Livewire\Admin;

use App\Models\DocumentType;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentTypes extends Component
{
    use WithPagination;

    public function render(): View
    {
        $doctypes = DocumentType::paginate(10);

        return view('livewire.admin.document-types', [
            'doctypes' => $doctypes,
        ]);
    }
}
