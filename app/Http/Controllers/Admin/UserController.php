<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | List Members
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $users = User::with('roles')
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }


    /*
    |--------------------------------------------------------------------------
    | Create Member
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view(
            'admin.users.create',
            compact('roles')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Store Member
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                'exists:roles,name',
            ],

        ]);


        $user = User::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => Hash::make(
                $validated['password']
            ),

            'is_active' => true,

        ]);


        /*
        |--------------------------------------------------------------------------
        | Assign Role
        |--------------------------------------------------------------------------
        */

        $user->assignRole(
            $validated['role']
        );


        /*
        |--------------------------------------------------------------------------
        | Activity Log
        |--------------------------------------------------------------------------
        */

        ActivityLogger::log(
            'member.created',
            "Created member: {$user->name} ({$user->email})"
        );


        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'Member created successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | View Member
    |--------------------------------------------------------------------------
    */

    public function show(User $user): View
    {
        $user->load('roles');

        return view(
            'admin.users.show',
            compact('user')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Edit Member
    |--------------------------------------------------------------------------
    */

    public function edit(User $user): View
    {
        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $user->load('roles');

        return view(
            'admin.users.edit',
            compact(
                'user',
                'roles'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Member
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        User $user
    ): RedirectResponse {

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'role' => [
                'required',
                'exists:roles,name',
            ],

        ]);


        $oldName = $user->name;
        $oldEmail = $user->email;


        $user->update([

            'name' => $validated['name'],

            'email' => $validated['email'],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Update Role
        |--------------------------------------------------------------------------
        */

        $user->syncRoles([
            $validated['role']
        ]);


        /*
        |--------------------------------------------------------------------------
        | Activity Log
        |--------------------------------------------------------------------------
        */

        ActivityLogger::log(
            'member.updated',
            "Updated member #{$user->id}: "
            . "{$oldName} → {$user->name}, "
            . "{$oldEmail} → {$user->email}"
        );


        return redirect()
            ->route(
                'admin.users.show',
                $user
            )
            ->with(
                'success',
                'Member updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(
        Request $request,
        User $user
    ): RedirectResponse {

        $validated = $request->validate([

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ]);


        $user->update([

            'password' => Hash::make(
                $validated['password']
            ),

        ]);


        ActivityLogger::log(
            'member.password_changed',
            "Changed password for member #{$user->id} ({$user->email})"
        );


        return redirect()
            ->route(
                'admin.users.show',
                $user
            )
            ->with(
                'success',
                'Password changed successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Activate
    |--------------------------------------------------------------------------
    */

    public function activate(
        User $user
    ): RedirectResponse {

        $user->update([
            'is_active' => true,
        ]);


        ActivityLogger::log(
            'member.activated',
            "Activated member #{$user->id} ({$user->email})"
        );


        return back()
            ->with(
                'success',
                'Member activated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Deactivate
    |--------------------------------------------------------------------------
    */

    public function deactivate(
        User $user
    ): RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | Prevent Admin from accidentally disabling themselves
        |--------------------------------------------------------------------------
        */

        if (auth()->id() === $user->id) {

            return back()
                ->with(
                    'error',
                    'You cannot deactivate your own account.'
                );
        }


        $user->update([
            'is_active' => false,
        ]);


        ActivityLogger::log(
            'member.deactivated',
            "Deactivated member #{$user->id} ({$user->email})"
        );


        return back()
            ->with(
                'success',
                'Member deactivated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function destroy(
        User $user
    ): RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | Prevent deleting yourself
        |--------------------------------------------------------------------------
        */

        if (auth()->id() === $user->id) {

            return back()
                ->with(
                    'error',
                    'You cannot delete your own account.'
                );
        }


        $userId = $user->id;
        $userName = $user->name;
        $userEmail = $user->email;


        /*
        |--------------------------------------------------------------------------
        | Delete
        |--------------------------------------------------------------------------
        */

        $user->delete();


        /*
        |--------------------------------------------------------------------------
        | Activity Log
        |--------------------------------------------------------------------------
        */

        ActivityLogger::log(
            'member.deleted',
            "Deleted member #{$userId}: "
            . "{$userName} ({$userEmail})"
        );


        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'Member deleted successfully.'
            );
    }
}