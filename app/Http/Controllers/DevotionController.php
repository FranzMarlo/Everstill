<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\Devotion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DevotionController extends Controller
{
    // Show all devotions of the logged-in user
    public function index()
    {
        $devotions = Devotion::where('author_id', Auth::id())
            ->with('verses')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('devotions.index', compact('devotions'));
    }

    // Show the "Add Devotion" form
    public function create()
    {
        $books = BibleBook::all();
        return view('devotions.create', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'date_published' => 'required|date',
            'verses.*.book_id' => 'required|exists:biblebook,book_id',
            'verses.*.chapter' => 'required|integer|min:1',
            'verses.*.verse' => 'required|integer|min:1',
            'verses.*.text' => 'required|string',
        ]);

        $devotion = Devotion::create([
            'author_id' => Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'date_published' => $validated['date_published'],
        ]);

        if (!empty($validated['verses'])) {
            foreach ($validated['verses'] as $verse) {
                $devotion->verses()->create($verse);
            }
        }

        return redirect()->route('user.devotions')->with('success', 'Devotion created successfully!');
    }

    public function show($id)
    {
        $devotion = Devotion::with('verses.book', 'author')
            ->findOrFail($id);

        if ($devotion->author_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        return view('devotions.show', compact('devotion'));
    }

    public function edit($id)
    {
        $devotion = Devotion::with('verses')->findOrFail($id);

        if ($devotion->author_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $books = BibleBook::all();
        return view('devotions.edit', compact('devotion', 'books'));
    }

    public function update(Request $request, $id)
    {
        $devotion = Devotion::findOrFail($id);

        // Check if user owns this devotion
        if ($devotion->author_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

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
            return redirect()->route('user.devotions')->with('success', 'Devotion updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update devotion: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        $devotion = Devotion::findOrFail($id);

        if ($devotion->author_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $devotion->delete();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.devotions')->with('success', 'Devotion deleted successfully!');
        }

        return redirect()->route('user.devotions')->with('success', 'Devotion deleted successfully!');
    }
}
