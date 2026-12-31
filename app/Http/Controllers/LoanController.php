<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'user', 'details.book'])
            ->latest()
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::where('status', 'ACTIVE')->orderBy('name')->get();
        $books = Book::where('stock_available', '>', 0)->orderBy('title')->get();

        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'loan_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'book_id' => ['required', 'exists:books,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $loan = DB::transaction(function () use ($data, $request) {
                $member = Member::lockForUpdate()->findOrFail($data['member_id']);
                if ($member->status !== 'ACTIVE') {
                    throw new \RuntimeException('Anggota sedang tidak aktif (SUSPENDED).');
                }

                $book = Book::lockForUpdate()->findOrFail($data['book_id']);
                if ($book->stock_available < $data['qty']) {
                    throw new \RuntimeException("Stok buku tidak cukup (tersedia: {$book->stock_available}).");
                }

                $loanCode = 'PJM-' . now()->format('YmdHis') . '-' . random_int(10, 99);

                $loan = Loan::create([
                    'loan_code' => $loanCode,
                    'member_id' => $member->id,
                    'user_id' => $request->user()->id,
                    'loan_date' => $data['loan_date'],
                    'due_date' => $data['due_date'],
                    'status' => 'BORROWED',
                    'source' => 'ADMIN',
                    'fine_amount' => 0,
                ]);

                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'book_id' => $book->id,
                    'qty' => $data['qty'],
                ]);

                $book->decrement('stock_available', $data['qty']);

                return $loan;
            });

            return redirect()->route('loans.show', $loan)->with('success', 'Peminjaman berhasil dicatat.');
        } catch (\RuntimeException $e) {
            return back()->withErrors(['loan' => $e->getMessage()])->withInput();
        }
    }

    public function show(Loan $loan)
    {
        $loan->load(['member', 'user', 'details.book']);
        return view('loans.show', compact('loan'));
    }

    public function returnBook(Request $request, Loan $loan)
    {
        $data = $request->validate([
            'return_date' => ['required', 'date'],
            'condition_return' => ['required', 'in:GOOD,DAMAGED,LOST'],
        ]);

        try {
            DB::transaction(function () use ($loan, $data) {
                $lockedLoan = Loan::with('details')->lockForUpdate()->findOrFail($loan->id);

                if ($lockedLoan->status === 'RETURNED') {
                    throw new \RuntimeException('Transaksi ini sudah dikembalikan.');
                }

                $lateDays = max(0, now()->parse($lockedLoan->due_date)->diffInDays(now()->parse($data['return_date']), false));
                $finePerDay = 2000;
                $fine = $lateDays * $finePerDay;

                foreach ($lockedLoan->details as $detail) {
                    $detail->update(['condition_return' => $data['condition_return']]);

                    $book = Book::lockForUpdate()->findOrFail($detail->book_id);
                    if ($data['condition_return'] === 'GOOD') {
                        $book->increment('stock_available', $detail->qty);
                    } elseif ($data['condition_return'] === 'DAMAGED') {
                        $fine += 5000 * $detail->qty;
                    } elseif ($data['condition_return'] === 'LOST') {
                        $book->decrement('stock_total', min($book->stock_total, $detail->qty));
                        $fine += 50000 * $detail->qty;
                    }
                }

                $lockedLoan->update([
                    'return_date' => $data['return_date'],
                    'status' => 'RETURNED',
                    'fine_amount' => $fine,
                ]);
            });

            return redirect()->route('loans.show', $loan)->with('success', 'Pengembalian berhasil diproses.');
        } catch (\RuntimeException $e) {
            return back()->withErrors(['return' => $e->getMessage()]);
        }
    }
}