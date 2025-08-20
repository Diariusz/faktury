<?php

namespace App\Http\Controllers;

use App\Models\{Invoice, Client};
use App\Http\Requests\StoreInvoiceRequest;
use App\Services\InvoiceCalculator;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = auth()->user()->invoices()->with('client')->latest()->paginate(10);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients = auth()->user()->clients()->orderBy('name')->get();
        return view('invoices.create', compact('clients'));
    }

    public function store(StoreInvoiceRequest $request, InvoiceCalculator $calc)
    {
        $user = $request->user();
        $v = $request->validated();
        $summary = $calc->summarize($v['items']);

        return DB::transaction(function () use ($user, $v, $summary) {
            // Prosta numeracja YYYY/MM/NNNN
            $ym = now()->format('Y/m');
            $seq = str_pad(
                (string) ($user->invoices()
                    ->whereYear('issue_date', now()->year)
                    ->whereMonth('issue_date', now()->month)
                    ->lockForUpdate()
                    ->count() + 1),
                4, '0', STR_PAD_LEFT
            );
            $number = "{$ym}/{$seq}";

            $invoice = $user->invoices()->create([
                'client_id'      => $v['client_id'],
                'number'         => $number,
                'issue_date'     => $v['issue_date'],
                'sale_date'      => $v['sale_date'] ?? null,
                'payment_date'   => $v['payment_date'] ?? null,
                'payment_method' => $v['payment_method'],
                'total_netto'    => $summary['total_netto'],
                'total_vat'      => $summary['total_vat'],
                'total_brutto'   => $summary['total_brutto'],
                'status'         => 'issued',
            ]);

            foreach ($summary['items'] as $item) {
                $invoice->items()->create($item);
            }

            return redirect()->route('invoices.show', $invoice)->with('status', 'Faktura utworzona');
        });
    }

    public function show(Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id(), 403);
        $invoice->load(['user','client','items']);
        return view('invoices.show', compact('invoice'));
    }
}
