<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SequenceService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

class SalesCreate extends Component
{
    public array $items = [];
    public ?int $client_id = null;
    public ?string $notes = null;
    public array $clients = [];
    public float $total = 0.0;

    public function mount(): void
    {
        $this->clients = Client::orderBy('name')->pluck('name', 'id')->toArray();
        $this->items = [];
        $this->total = 0.0;
    }

    #[On('productSelected')]
    public function onProductSelected(array $product): void
    {
        $this->items[] = [
            'product_id' => (int) ($product['id'] ?? 0),
            'name' => (string) ($product['name'] ?? 'Produit'),
            'qty' => 1,
            'unit_price' => $this->formatNumber((float) ($product['sale_price'] ?? 0)),
        ];

        $this->recalc();
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
        $this->recalc();
    }

    public function updatedItems(): void
    {
        foreach ($this->items as $i => $row) {
            $qty = max(1, (int) ($row['qty'] ?? 1));
            $price = $this->normalizeAmount($row['unit_price'] ?? null);
            $price = $price !== null && $price !== '' ? max(0, (float) $price) : 0.0;
            $this->items[$i]['qty'] = $qty;
            $this->items[$i]['unit_price'] = $this->formatNumber($price);
        }

        $this->recalc();
    }

    private function recalc(): void
    {
        $total = 0.0;
        foreach ($this->sanitizedItems() as $row) {
            $total += ((int) ($row['qty'] ?? 0)) * ((float) ($row['unit_price'] ?? 0));
        }

        $this->total = $total;
    }

    private function validateStock(array $sanitizedItems): void
    {
        $requested = [];
        foreach ($sanitizedItems as $row) {
            $pid = (int) ($row['product_id'] ?? 0);
            if ($pid <= 0) {
                continue;
            }

            $requested[$pid] = ($requested[$pid] ?? 0) + (int) ($row['qty'] ?? 0);
        }

        if (!$requested) {
            return;
        }

        $stocks = Product::whereIn('id', array_keys($requested))->pluck('stock', 'id');
        foreach ($requested as $pid => $qty) {
            $stock = (int) ($stocks[$pid] ?? 0);
            if ($qty > $stock) {
                $name = optional(Product::find($pid))->name ?? 'Produit';
                $this->addError('items', "Le produit {$name} n'a que {$stock} en stock.");
            }
        }
    }

    #[On('clientCreated')]
    public function onClientCreated(array $client): void
    {
        $this->clients = Client::orderBy('name')->pluck('name', 'id')->toArray();
        $this->client_id = (int) ($client['id'] ?? 0);
    }

    #[On('clientSelected')]
    public function onClientSelected(array $client): void
    {
        $this->clients = Client::orderBy('name')->pluck('name', 'id')->toArray();
        $this->client_id = (int) ($client['id'] ?? 0);
    }

    public function save(SequenceService $seq)
    {
        $this->resetErrorBag();
        $sanitizedItems = $this->sanitizedItems();

        $validator = Validator::make(
            [
                'client_id' => $this->client_id,
                'items' => $sanitizedItems,
            ],
            [
                'client_id' => 'required|exists:clients,id',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.qty' => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
            ],
            [
                'client_id.required' => 'Le client est obligatoire.',
                'items.required' => 'Veuillez ajouter au moins un article.',
                'items.*.product_id.required' => 'Le produit est obligatoire.',
                'items.*.product_id.exists' => 'Le produit sélectionné est invalide.',
                'items.*.qty.required' => 'La quantité est obligatoire.',
                'items.*.qty.integer' => 'La quantité doit être un entier.',
                'items.*.qty.min' => 'La quantité doit être au moins 1.',
                'items.*.unit_price.required' => 'Le prix unitaire est obligatoire.',
                'items.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
                'items.*.unit_price.min' => 'Le prix unitaire doit être au moins 0.',
            ],
            [
                'client_id' => 'client',
                'items' => 'articles',
            ]
        );

        if ($validator->fails()) {
            $this->setErrorBag($validator->errors());
            return;
        }

        $this->validateStock($sanitizedItems);
        if ($this->getErrorBag()->any()) {
            return;
        }

        DB::transaction(function () use ($seq, $sanitizedItems) {
            $code = $seq->next('INV');
            $sale = Sale::create([
                'client_id' => $this->client_id,
                'code' => $code,
                'status' => 'en_attente',
                'sold_at' => now(),
                'total_ht' => 0,
                'total_ttc' => 0,
                'notes' => $this->notes,
            ]);

            $total = 0.0;
            foreach ($sanitizedItems as $row) {
                $qty = (int) $row['qty'];
                $unitPrice = (float) $row['unit_price'];
                $subtotal = $qty * $unitPrice;

                $sale->items()->create([
                    'product_id' => (int) $row['product_id'],
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $sale->update(['total_ht' => $total, 'total_ttc' => $total]);
        });

        return redirect()->route('sales.index')->with('success', 'Vente créée.');
    }

    #[Layout('layouts.master')]
    public function render()
    {
        return view('livewire.sales-create');
    }

    private function sanitizedItems(): array
    {
        $sanitized = [];
        foreach ($this->items as $row) {
            $qty = max(1, (int) ($row['qty'] ?? 1));
            $price = $this->normalizeAmount($row['unit_price'] ?? null);
            $price = $price !== null && $price !== '' ? max(0, (float) $price) : 0.0;

            $sanitized[] = [
                'product_id' => (int) ($row['product_id'] ?? 0),
                'name' => (string) ($row['name'] ?? ''),
                'qty' => $qty,
                'unit_price' => $price,
            ];
        }

        return $sanitized;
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

    private function formatNumber(float $num): string
    {
        return number_format($num, 0, ',', ' ');
    }
}
