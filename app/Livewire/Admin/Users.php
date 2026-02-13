<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;

    public function render()
    {
        $users = User::orderBy('lastname')->paginate(10);
        return view('livewire.admin.users', [
            'users' => $users,
        ]);
    }

    public function anonymizeUser($id)
    {
        $uuid = Str::uuid();
        User::where('id', $id)->update([
            'name' => 'Deleted User ' . $uuid,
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
