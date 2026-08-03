<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller {
    public function show() {
        $books = Book::orderby('created_at', 'asc')->get();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $books,
                'count' => $books->count()
            ]);
        }

        return view('books', ['books' => $books]);
    }

    public function search($id) {
        $book = Book::findOrFail($id);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $book
            ]);
        }

        return view('book', ['book' => $book]);
    }

    public function create() {
        return view('create_book');
    } 

    public function store(Request $request) {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'passage'  => 'nullable|string',
            'review'   => 'nullable|string',
            'rating'   => 'nullable|numeric|min:0|max:5',
            'cover'    => 'nullable|image|mimes:jpeg,png,gif|max:2048',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $data = [
            'name'     => $validated['name'],
            'synopsis' => $validated['synopsis'] ?? null,
            'passage'  => $validated['passage'] ?? null,
            'review'   => $validated['review'] ?? null,
            'rating'   => $validated['rating'] ?? 0,
            'cover'    => $coverPath,
            'user_id'  => auth()->id(),
        ];

        $book = Book::create($data);

        return redirect('users/dashboard')->with('success', 'Book created successfully!');
    }

    public function edit($id) {
        $book = Book::find($id);

        if ($book->user_id !== auth()->id()) {
            abort(403, 'This book does not belong to you');
        }

        return view('edit_book', ['book' => $book]);
    }

    public function update(Request $request, $id) {
        $book = Book::find($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'passage' => 'nullable|string',
            'review' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:5',
            'cover' => 'nullable|image|mimes:jpeg,png,gif|max:2048'
        ]);

        $data = [
            'name' => $validated['name'],
            'synopsis' => $validated['synopsis'],
            'passage' => $validated['passage'],
            'review' => $validated['review'],
            'rating' => $validated['rating'],
        ];

        if ($request->hasFile('cover')) {
            if ($book->cover && Storage::disk('public')->exists($book->cover)) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect("/users/books/{$id}")->with('success', 'Book updated successfully!');
    }

    public function delete($id) {
        $book = Book::find($id);

        if ($book->user_id !== auth()->id()) {
            abort(403, 'This book does not belong to you');
        }

        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        Book::destroy($id);

        return redirect("/users/dashboard")->with('success', 'Book deleted successfully!');
    }
}