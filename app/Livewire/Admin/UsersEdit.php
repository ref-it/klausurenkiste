<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class UsersEdit extends Component
{
    #[Locked]
    public int $id;

    public string $firstname;

    public string $lastname;

    public string $username;

    public string $credits;

    public bool $visibilityPublic;

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function render(): View
    {
        $user = User::findOrFail($this->id);
        $this->firstname = $user->firstname;
        $this->lastname = $user->lastname;
        $this->username = $user->username;
        $this->credits = (string) $user->credits;
        $this->visibilityPublic = $user->visibility_public;

        return view('livewire.admin.users-edit');
    }

    public function save(): void
    {
        User::where('id', $this->id)->update([
            'credits' => $this->credits,
            'visibility_public' => $this->visibilityPublic,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/admin/users', navigate: true);
    }
}
