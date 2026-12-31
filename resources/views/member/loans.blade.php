@extends('layouts.catalog')

@section('title', 'Pinjaman Saya')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:flex-end; gap:16px; flex-wrap:wrap; margin-bottom:22px;">
    <div>
        <h1 style="margin:0; font-family:'Fraunces',serif; font-size:30px;">Pinjaman Saya</h1>
        <p style="margin:6px 0 0; color:var(--muted); font-size:13px;">
            {{ $member->name }} · {{ $member->member_code }} · Status {{ $member->status }}
        </p>
    </div>
    <a href="{{ route('catalog.index') }}" class="btn btn-outline">Jelajahi Katalog</a>
</div>

<section class="panel">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <thead>
            <tr style="background:var(--bg); border-bottom:1px solid var(--line); text-align:left;">
                <th style="padding:12px 18px; font-size:11px; text-transform:uppercase; color:var(--muted);">Kode</th>
                <th style="padding:12px 18px; font-size:11px; text-transform:uppercase; color:var(--muted);">Buku</th>
                <th style="padding:12px 18px; font-size:11px; text-transform:uppercase; color:var(--muted);">Tgl Pinjam</th>
                <th style="padding:12px 18px; font-size:11px; text-transform:uppercase; color:var(--muted);">Jatuh Tempo</th>
                <th style="padding:12px 18px; font-size:11px; text-transform:uppercase; color:var(--muted);">Status</th>
                <th style="padding:12px 18px; font-size:11px; text-transform:uppercase; color:var(--muted);">Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr style="border-bottom:1px solid var(--line);">
                    <td style="padding:14px 18px; font-weight:700;">{{ $loan->code ?? ('PJM-' . $loan->id) }}</td>
                    <td style="padding:14px 18px;">
                        @foreach ($loan->details as $detail)
                            <div>{{ $detail->book->title ?? '-' }} ({{ $detail->qty }})</div>
                        @endforeach
                    </td>
                    <td style="padding:14px 18px; color:var(--muted);">{{ optional($loan->loan_date)->format('d M Y') ?? $loan->loan_date }}</td>
                    <td style="padding:14px 18px; color:var(--muted);">{{ optional($loan->due_date)->format('d M Y') ?? $loan->due_date }}</td>
                    <td style="padding:14px 18px;">
                        <span style="padding:4px 10px; border-radius:999px; background:var(--ice); font-size:12px; font-weight:700;">
                            {{ $loan->status }}
                        </span>
                    </td>
                    <td style="padding:14px 18px; font-variant-numeric:tabular-nums;">
                        Rp {{ number_format((int) ($loan->fine_amount ?? 0), 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:36px; text-align:center; color:var(--muted);">
                        Belum ada riwayat peminjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($loans->hasPages())
        <div style="padding:14px 18px; border-top:1px solid var(--line);">
            {{ $loans->links() }}
        </div>
    @endif
</section>
@endsection