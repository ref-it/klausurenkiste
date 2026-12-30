<?php

namespace App\Livewire\Admin;

use App\Models\OidcSession;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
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
        $uuid = (string) Str::uuid();

        DB::transaction(function () use ($id, $uuid): void {
            User::where('id', $id)->update([
                'name' => 'Deleted User '.$uuid,
                // Unique column, .invalid never resolves (RFC 2606)
                'email' => $uuid.'@deleted.invalid',
                'groups' => '[]',
                'username' => 'deleted-'.$uuid,
                'oidc_sub' => null,
                'firstname' => 'Deleted User',
                'lastname' => $uuid,
                'avatar' => null,
                'credits' => 0,
                'visibility_public' => false,
            ]);

            // End all active sessions
            DB::table('sessions')->where('user_id', $id)->delete();
            OidcSession::where('user_id', $id)->delete();
        });
    }
}
