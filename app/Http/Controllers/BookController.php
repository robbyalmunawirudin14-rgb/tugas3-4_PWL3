<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Bookshelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['category', 'bookshelf'])->paginate(10);
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        $bookshelfs = Bookshelf::all();
        return view('books.create', compact('categories', 'bookshelfs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'year'         => 'required|digits:4|integer',
            'publisher'    => 'required|string|max:255',
            'city'         => 'required|string|max:255',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'bookshelf_id' => 'required|exists:bookshelfs,id',
            'category_id'  => 'required|exists:categories,id',
        ]);

        $data = $request->only(['title', 'author', 'year', 'publisher', 'city', 'bookshelf_id', 'category_id']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            $data['cover'] = 'no-cover.jpg';
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'bookshelf', 'loanDetails.loan.user']);
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        $bookshelfs = Bookshelf::all();
        return view('books.edit', compact('book', 'categories', 'bookshelfs'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'year'         => 'required|digits:4|integer',
            'publisher'    => 'required|string|max:255',
            'city'         => 'required|string|max:255',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'bookshelf_id' => 'required|exists:bookshelfs,id',
            'category_id'  => 'required|exists:categories,id',
        ]);

        $data = $request->only(['title', 'author', 'year', 'publisher', 'city', 'bookshelf_id', 'category_id']);

        if ($request->hasFile('cover')) {
            if ($book->cover && $book->cover !== 'no-cover.jpg') {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover && $book->cover !== 'no-cover.jpg') {
            Storage::disk('public')->delete($book->cover);
        }
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
