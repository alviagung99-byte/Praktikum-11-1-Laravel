<?php

namespace Modules\Loans\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Loans\Http\Requests\LoanRequest;
use Modules\Loans\Models\Loan;

class LoanController extends Controller
{
    /**
     * Pastikan user adalah admin atau pemilik peminjaman; abort 403 jika bukan.
     */
    private function ensureOwned(Request $request, Loan $loan): void
    {
        abort_unless(
            $request->user()->role === 'admin' || $loan->user_id === $request->user()->id,
            403
        );
    }

    public function index(Request $request)
    {
        $loans = Loan::with('book')
            ->when(
                $request->user()->role !== 'admin',
                fn ($q) => $q->where('user_id', $request->user()->id)
            )
            ->latest()
            ->get();

        return response()->json($loans->map(fn ($loan) => [
            'id'               => $loan->id,
            'user_id'          => $loan->user_id,
            'book_id'          => $loan->book_id,
            'book'             => $loan->book ? [
                'id'     => $loan->book->id,
                'judul'  => $loan->book->judul,
                'penulis'=> $loan->book->penulis,
            ] : null,
            'tanggal_pinjam'   => $loan->tanggal_pinjam?->format('Y-m-d'),
            'tanggal_kembali'  => $loan->tanggal_kembali?->format('Y-m-d'),
            'status'           => $loan->status,
            'created_at'       => $loan->created_at,
        ]));
    }

    public function store(LoanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $loan = Loan::create($data);

        return response()->json($loan->load('book'), 201);
    }

    public function update(LoanRequest $request, Loan $loan)
    {
        $this->ensureOwned($request, $loan);

        $loan->update($request->validated());

        return response()->json($loan->load('book'));
    }

    public function destroy(Request $request, Loan $loan)
    {
        $this->ensureOwned($request, $loan);

        $loan->delete();

        return response()->json(['message' => 'Peminjaman berhasil dihapus.']);
    }
}
