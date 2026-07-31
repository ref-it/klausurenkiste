<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Flux\Flux;
use Livewire\Attributes\Locked;
use Livewire\Component;

class UsersEdit extends Component
{
    #[Locked]
    public $id;

    public string $firstname;

    public string $lastname;

    public string $username;

    public string $credits;

    public bool $visibilityPublic;

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
    {
        $user = User::where('id', $this->id)->first();
        $this->firstname = $user->firstname;
        $this->lastname = $user->lastname;
        $this->username = $user->username;
        $this->credits = $user->credits;
        $this->visibilityPublic = $user->visibility_public;

        return view('livewire.admin.users-edit');
    }

    public function save()
    {
        User::where('id', $this->id)->update([
            'credits' => $this->credits,
            'visibility_public' => $this->visibilityPublic,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/admin/users', navigate: true);
    }
}
