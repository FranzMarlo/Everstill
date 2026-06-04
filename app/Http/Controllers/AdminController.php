<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Devotion;
use App\Models\BibleBook;

class AdminController extends Controller
{
    public function users()
    {
        // Fetch all users
        $users = User::all();

        // Return the users.blade.php view and pass the users data
        return view('users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,user',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);

        // Always return JSON since this is called via fetch
        return response()->json(['success' => true]);
    }


    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id, // ignore current user's email
            'role' => 'required|in:admin,user',
            'password' => 'nullable|string|min:6', // password optional
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }


    public function devotions()
    {
        $devotions = Devotion::with('author', 'verses.book')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.devotions', compact('devotions'));
    }

    public function editDevotion($id)
    {
        $devotion = Devotion::with('verses')->findOrFail($id);
        $books = BibleBook::all();

        return view('devotions.edit', compact('devotion', 'books'));
    }

    public function updateDevotion(Request $request, $id)
    {
        $devotion = Devotion::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'date_published' => 'required|date',
            'verses.*.book_id' => 'required|exists:biblebook,book_id',
            'verses.*.chapter' => 'required|integer|min:1',
            'verses.*.verse' => 'required|integer|min:1',
            'verses.*.text' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $devotion->update([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'date_published' => $validated['date_published'],
            ]);

            $devotion->verses()->delete();

            if (!empty($validated['verses'])) {
                foreach ($validated['verses'] as $verse) {
                    $devotion->verses()->create($verse);
                }
            }

            DB::commit();

            return redirect()->route('admin.devotions')->with('success', 'Devotion updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update devotion: ' . $e->getMessage()])->withInput();
        }
    }

}
