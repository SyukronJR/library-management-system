<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $categoryId = $request->integer('category_id') ?: null;

        $categories = Category::orderBy('name')->get();

        $recommendedBooks = Book::with('category')
            ->withSum('loanDetails as total_borrowed', 'qty')
            ->orderByDesc('is_recommended')
            ->orderByDesc('total_borrowed')
            ->orderByDesc('stock_available')
            ->limit(4)
            ->get();

        $books = Book::with('category')
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('author', 'like', "%{$q}%")
                        ->orWhere('isbn', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('books.index', compact(
            'books',
            'categories',
            'recommendedBooks',
            'q',
            'categoryId'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'isbn' => ['required', 'string', 'max:50', 'unique:books,isbn'],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'publish_year' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'shelf_location' => ['nullable', 'string', 'max:50'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'is_recommended' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('books', 'public');
        }

        $data['is_recommended'] = $request->boolean('is_recommended');
        $data['stock_available'] = $data['stock_total'];
        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'isbn' => ['required', 'string', 'max:50', 'unique:books,isbn,' . $book->id],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'publish_year' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'shelf_location' => ['nullable', 'string', 'max:50'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'is_recommended' => ['nullable', 'boolean'],
        ]);

        $borrowedCount = max(0, $book->stock_total - $book->stock_available);
        if ($data['stock_total'] < $borrowedCount) {
            return back()->withErrors([
                'stock_total' => "Stok total tidak boleh kurang dari jumlah yang sedang dipinjam ({$borrowedCount}).",
            ])->withInput();
        }

        if ($request->hasFile('cover')) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('books', 'public');
        }

        $data['is_recommended'] = $request->boolean('is_recommended');
        $data['stock_available'] = $data['stock_total'] - $borrowedCount;
        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->loanDetails()->exists()) {
            return back()->withErrors(['book' => 'Buku sudah punya riwayat transaksi dan tidak bisa dihapus.']);
        }

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku dihapus.');
    }
}