<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $perPage = (int) $request->get('per_page', 15);
        $allowedPerPage = [10, 15, 25, 50];

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 15;
        }

        $suppliers = Supplier::query()
            ->when($q, function ($builder) use ($q) {
                $builder->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers', 'q', 'perPage', 'allowedPerPage'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(StoreSupplierRequest $request)
    {
        Supplier::create($request->validated());

        return redirect()->route('suppliers.index')->with('success', 'Fournisseur créé.');
    }

    public function show(Supplier $supplier)
    {
        $orders = $supplier->purchaseOrders()
            ->withSum('payments as paid_amount', 'amount')
            ->latest('ordered_at')
            ->paginate(10);

        return view('suppliers.show', compact('supplier', 'orders'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $supplier->update($request->validated());

        return redirect()->route('suppliers.index')->with('success', 'Fournisseur mis à jour.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Fournisseur supprimé.');
    }

    public function toggleStatus(Supplier $supplier)
    {
        $current = strtolower((string) ($supplier->status ?? ''));
        $isActive = in_array($current, ['active', 'actif', ''], true);

        $supplier->status = $isActive ? 'inactive' : 'active';
        $supplier->save();

        return redirect()->route('suppliers.index')->with('success', $supplier->status === 'active' ? 'Fournisseur activé.' : 'Fournisseur désactivé.');
    }
}
