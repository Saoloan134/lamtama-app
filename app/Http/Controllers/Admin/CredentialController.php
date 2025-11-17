<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CredentialController extends Controller
{
    /**
     * Display the setup guide page.
     */
    public function setup()
    {
        return view('admin.credentials.setup');
    }

    /**
     * Display a listing of the admin credentials.
     */
    public function index()
    {
        $credentials = User::whereIn('role', ['admin', 'staff'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.credentials.index', [
            'credentials' => $credentials
        ]);
    }

    /**
     * Store a newly created credential in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username|min:3|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/',
            'role' => 'required|in:admin,staff',
        ], [
            'username.unique' => 'This username is already taken.',
            'email.unique' => 'This email is already registered.',
            'password.regex' => 'Password must contain uppercase, lowercase, and numbers.',
            'password.min' => 'Password must be at least 8 characters long.',
        ]);

        try {
            User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            return redirect()->route('admin.credentials.index')
                ->with('success', 'Admin credentials created successfully! Username: ' . $validated['username']);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create credentials. Please try again.');
        }
    }

    /**
     * Update the specified credential in storage.
     */
    public function update(Request $request, User $credential)
    {
        // Verify the credential is an admin or staff
        if (!in_array($credential->role, ['admin', 'staff'])) {
            return back()->with('error', 'Invalid credential.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                Rule::unique('users', 'username')->ignore($credential->id),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($credential->id),
            ],
            'password' => 'nullable|string|min:8|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/',
            'role' => 'required|in:admin,staff',
        ], [
            'username.unique' => 'This username is already taken.',
            'email.unique' => 'This email is already registered.',
            'password.regex' => 'Password must contain uppercase, lowercase, and numbers.',
            'password.min' => 'Password must be at least 8 characters long.',
        ]);

        try {
            $credential->update([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ]);

            // Update password only if provided
            if (!empty($validated['password'])) {
                $credential->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            return redirect()->route('admin.credentials.index')
                ->with('success', 'Credentials updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update credentials. Please try again.');
        }
    }

    /**
     * Remove the specified credential from storage.
     */
    public function destroy(User $credential)
    {
        // Verify the credential is an admin or staff
        if (!in_array($credential->role, ['admin', 'staff'])) {
            return back()->with('error', 'Invalid credential.');
        }

        // Prevent deleting the last admin
        $adminCount = User::where('role', 'admin')->count();
        if ($credential->role === 'admin' && $adminCount <= 1) {
            return back()->with('error', 'Cannot delete the last admin account.');
        }

        try {
            $deletedUsername = $credential->username;
            $credential->delete();

            return redirect()->route('admin.credentials.index')
                ->with('success', 'Credentials deleted successfully! (Username: ' . $deletedUsername . ')');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete credentials. Please try again.');
        }
    }
}
