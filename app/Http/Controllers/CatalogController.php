<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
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

        return view('catalog.index', compact(
            'books',
            'categories',
            'recommendedBooks',
            'q',
            'categoryId'
        ));
    }

    public function show(Book $book)
    {
        $book->load('category');

        return view('catalog.show', compact('book'));
    }
}