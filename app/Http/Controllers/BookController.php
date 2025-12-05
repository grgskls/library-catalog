<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Services\CurrencyService;

class BookController extends Controller
{
    private $currency;

    public function __construct(CurrencyService $currency)
    {
        $this->currency = $currency;
    }

    public function index()
    {
        $books = Book::with(['author', 'category'])->get();

        $books->each(function ($b) {
            $b->price_eur = $this->currency->convertHufToEur($b->price_huf);
        });

        return response()->json($books);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id',
            'release_date' => 'required|date',
            'price_huf' => 'required|numeric|min:1',
        ]);

        $book = Book::create($validated);

        return response()->json($book, 201);
    }

    public function show($id)
    {
        $book = Book::with(['author', 'category'])->find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $bookData = $book->toArray();
        $bookData['price_eur'] = $this->currency->convertHufToEur($book->price_huf);

        return response()->json($bookData);
    }

    public function search(string $text)
    {
        $books = Book::where('title', 'LIKE', "%$text%")
            ->orWhereHas('author', function ($query) use ($text) {
                $query->where('name', 'LIKE', "%$text%");
            })
            ->orWhereHas('category', function ($query) use ($text) {
                $query->where('name', 'LIKE', "%$text%");
            })
            ->with(['author', 'category'])
            ->get();

        return response()->json($books);
    }

    public function expensiveBooks(Request $request)
    {
        $avg = Book::avg('price_huf');

        $books = Book::where('price_huf', '>', $avg)
            ->with(['author', 'category'])
            ->get();

        return response()->json($books);
    }

    public function popularCategories(Request $request)
    {
        $categories = Book::select('category_id')
            ->selectRaw('AVG(price_huf) as avg_price')
            ->groupBy('category_id')
            ->orderByDesc('avg_price')
            ->with('category')
            ->take(3)
            ->get();

        return response()->json($categories);
    }

    public function topFantasyAndSciFiBooks(Request $request)
    {
        $categories = ['Fantasy', 'Science Fiction'];

        $books = Book::whereHas('category', function ($query) use ($categories) {
                $query->whereIn('name', $categories);
            })
            ->orderByDesc('price_huf')
            ->with(['author', 'category'])
            ->take(3)
            ->get();

        return response()->json($books);
    }
}
