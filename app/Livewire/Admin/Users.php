<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;

    public function render(): View
    {
        $users = User::orderBy('lastname')->paginate(10);

        return view('livewire.admin.users', [
            'users' => $users,
        ]);
    }

    public function anonymizeUser(int $id): void
    {
        $uuid = Str::uuid();
        User::where('id', $id)->update([
            'name' => 'Deleted User '.$uuid,
            'email' => '',
            'groups' => '[]',
            'username' => '',
            'firstname' => 'Deleted User',
            'lastname' => $uuid,
            'oidc_token' => '',
            'oidc_refresh_token' => '',
            'oidc_id_token' => '',
            'credits' => 0,
        ]);
    }
}
