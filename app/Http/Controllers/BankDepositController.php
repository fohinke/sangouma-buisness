<?php

namespace App\Http\Controllers;

use App\Models\BankDeposit;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BankDepositController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $from = $request->get('from');
        $to = $request->get('to');
        $perPage = (int) $request->get('per_page', 15);
        $allowed = [10, 15, 25, 50];

        if (! in_array($perPage, $allowed, true)) {
            $perPage = 15;
        }

        $baseQuery = BankDeposit::query()
            ->when($q, function ($builder) use ($q) {
                $builder->where(function ($query) use ($q) {
                    $query->where('reference', 'like', "%{$q}%")
                        ->orWhere('bank_name', 'like', "%{$q}%")
                        ->orWhere('account_number', 'like', "%{$q}%")
                        ->orWhere('method', 'like', "%{$q}%")
                        ->orWhere('notes', 'like', "%{$q}%");
                });
            })
            ->when($from, function ($builder) use ($from) {
                $builder->where('deposited_at', '>=', Carbon::parse($from)->startOfDay());
            })
            ->when($to, function ($builder) use ($to) {
                $builder->where('deposited_at', '<=', Carbon::parse($to)->endOfDay());
            });

        $deposits = (clone $baseQuery)
            ->latest('deposited_at')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $stats = [
            'count' => (clone $baseQuery)->count(),
            'total' => (float) ((clone $baseQuery)->sum('amount') ?? 0),
            'latest' => (clone $baseQuery)->latest('deposited_at')->first(),
            'banks' => (clone $baseQuery)->whereNotNull('bank_name')->distinct('bank_name')->count('bank_name'),
        ];

        return view('bank-deposits.index', compact('deposits', 'q', 'from', 'to', 'perPage', 'allowed', 'stats'));
    }

    public function create()
    {
        return view('bank-deposits.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'amount' => $this->normalizeAmount($request->input('amount')),
        ]);

        $data = $request->validate([
            'reference' => ['nullable','string','max:100','unique:bank_deposits,reference'],
            'bank_name' => ['required','string','max:255'],
            'account_number' => ['nullable','string','max:255'],
            'amount' => ['required','numeric','min:0.01'],
            'deposited_at' => ['nullable','date'],
            'method' => ['nullable','string','max:100'],
            'notes' => ['nullable','string'],
        ]);

        BankDeposit::create([
            'reference' => $data['reference'] ?? null,
            'bank_name' => $data['bank_name'],
            'account_number' => $data['account_number'] ?? null,
            'amount' => $data['amount'],
            'deposited_at' => isset($data['deposited_at']) ? Carbon::parse($data['deposited_at']) : now(),
            'method' => $data['method'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('bank-deposits.index')->with('success', 'Depot bancaire enregistre.');
    }

    public function show(BankDeposit $bank_deposit)
    {
        return view('bank-deposits.show', ['deposit' => $bank_deposit]);
    }

    private function normalizeAmount(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $clean = preg_replace('/[^0-9,.\-]/', '', $value);
        if ($clean === null) {
            return null;
        }

        $clean = str_replace(',', '.', str_replace(' ', '', $clean));

        $dotCount = substr_count($clean, '.');
        if ($dotCount > 1) {
            $parts = explode('.', $clean);
            $decimal = array_pop($parts);
            $clean = implode('', $parts).'.'.$decimal;
        }

        return $clean;
    }
}
