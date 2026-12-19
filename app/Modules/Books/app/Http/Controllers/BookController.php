<?php

namespace Modules\Books\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Modules\Books\Http\Requests\BookRequest;
use Modules\Books\Models\Book;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->string('search')->toString();
                $query->where(function ($q) use ($term) {
                    $q->where('judul', 'like', "%{$term}%")
                      ->orWhere('penulis', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Books/Index', [
            'books'   => $books,
            'filters' => $request->only('search'),
        ]);
    }

    /**
     * GET /api/books — daftar buku format JSON (tanpa login)
     */
    public function apiIndex(Request $request)
    {
        $books = Book::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->string('search')->toString();
                $query->where(function ($q) use ($term) {
                    $q->where('judul', 'like', "%{$term}%")
                      ->orWhere('penulis', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json($books);
    }

    public function store(BookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'local');
        }

        Book::create($data);

        return back()->with('success', 'Buku berhasil ditambahkan.');
    }

    public function update(BookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('local')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'local');
        }

        $book->update($data);

        return back()->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        // Hapus cover saat buku dihapus
        if ($book->cover) {
            Storage::disk('local')->delete($book->cover);
        }

        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    /**
     * GET /api/books/{book}/cover — endpoint publik untuk membuka sampul buku.
     */
    public function cover(Book $book): StreamedResponse
    {
        abort_unless($book->cover && Storage::disk('local')->exists($book->cover), 404);

        return Storage::disk('local')->response($book->cover);
    }
}
