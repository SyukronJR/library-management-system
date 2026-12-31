<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MemberLoanController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();

        $loans = Loan::with(['user', 'details.book'])
            ->where('member_id', $member->id)
            ->latest()
            ->paginate(10);

        return view('member.loans', compact('member', 'loans'));
    }

    public function store(Request $request, Book $book)
    {
        $member = Auth::guard('member')->user();

        if (strtoupper((string) $member->status) !== 'ACTIVE') {
            return back()->withErrors(['loan' => 'Akun anggota Anda belum aktif untuk meminjam buku.']);
        }

        $qty = max(1, (int) $request->input('qty', 1));

        try {
            DB::transaction(function () use ($member, $book, $qty) {
                $lockedBook = Book::whereKey($book->id)->lockForUpdate()->firstOrFail();

                if ($lockedBook->stock_available < $qty) {
                    throw new \RuntimeException('Stok buku tidak mencukupi.');
                }

                $loanCode = 'PJM-' . now()->format('YmdHis') . '-' . random_int(10, 99);

                $loan = Loan::create([
                    'loan_code' => $loanCode,
                    'member_id' => $member->id,
                    'user_id' => null,
                    'loan_date' => now()->toDateString(),
                    'due_date' => now()->addDays(7)->toDateString(),
                    'status' => 'BORROWED',
                    'source' => 'SELF_SERVICE',
                    'fine_amount' => 0,
                ]);

                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'book_id' => $lockedBook->id,
                    'qty' => $qty,
                ]);

                $lockedBook->decrement('stock_available', $qty);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['loan' => $e->getMessage()]);
        }

        return redirect()->route('member.loans')->with('success', 'Pengajuan peminjaman mandiri berhasil dicatat.');
    }
}