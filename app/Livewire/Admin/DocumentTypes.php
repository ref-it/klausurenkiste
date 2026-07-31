<?php

namespace App\Livewire\Admin;

use App\Models\DocumentType;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentTypes extends Component
{
    use WithPagination;

    public function render()
    {
        $doctypes = DocumentType::paginate(10);

        return view('livewire.admin.document-types', [
            'doctypes' => $doctypes,
        ]);
    }
}
