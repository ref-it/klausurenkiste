<?php

namespace App\Livewire\Documents;

use App\Models\Faculty;
use App\Models\Module;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ModulesIndex extends Component
{
    use WithPagination;

    public string $sortBy = 'modules.title';

    public string $sortDirection = 'asc';

    #[Url]
    public ?string $moduleTitle = null;

    /** @var array<int, string> */
    #[Url]
    public array $faculty = [];

    public function render(): View
    {
        $modulesQuery = Module::query();

        if ($this->moduleTitle) {
            $modulesQuery->where('modules.title', 'like', '%'.$this->moduleTitle.'%');
        }

        if (count($this->faculty) > 0) {
            $modulesQuery->where(function (Builder $facultyQuery) {
                foreach ($this->faculty as $key => $fac) {
                    if ($key === 0) {
                        $facultyQuery->where('modules.faculty', $fac);
                    } else {
                        $facultyQuery->orWhere('modules.faculty', $fac);
                    }
                }
            });
        }

        $modulesQuery->tap(fn ($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection === 'desc' ? 'desc' : 'asc') : $query)
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->select(
                'modules.id',
                'modules.title',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en'
            )
            ->withCount('documents_available')
            ->has('documents', '>', 0);
        $modules = $modulesQuery->paginate(10);

        $faculties = Faculty::orderBy('title_de')->get();

        return view('livewire.documents.modules-index', [
            'modules' => $modules,
            'faculties' => $faculties,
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
