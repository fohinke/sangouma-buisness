<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de livraison {{ $sale->code }}</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; margin: 0; }
        .document { position: relative; }
        .topbar { height: 10px; background: #1d4ed8; border-radius: 999px; margin-bottom: 18px; }
        .header-table, .meta-table, .signature-table { width: 100%; border-collapse: collapse; }
        .header-table td, .meta-table td { vertical-align: top; }
        .brand-title { font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .brand-meta { font-size: 11px; color: #475569; line-height: 1.6; }
        .doc-box {
            text-align: right;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 14px 16px;
        }
        .doc-label { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #64748b; }
        .doc-title { font-size: 26px; font-weight: 800; color: #0f172a; margin: 6px 0 2px; }
        .doc-code { font-size: 13px; color: #0f172a; font-weight: 700; }
        .section-space { height: 16px; }
        .panel {
            border: 1px solid #dbe4ee;
            border-radius: 14px;
            padding: 14px 16px;
            background: #fff;
        }
        .panel-muted { background: #f8fafc; }
        .panel-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #64748b;
            margin-bottom: 8px;
        }
        .panel-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
        .panel-line { color: #475569; line-height: 1.7; }
        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            border: 1px solid #dbe4ee;
            border-radius: 16px;
            overflow: hidden;
        }
        .items thead th {
            background: #0f172a;
            color: #fff;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .06em;
            padding: 12px 14px;
        }
        .items tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        .items tbody tr:nth-child(even) td { background: #f8fafc; }
        .items tbody tr:last-child td { border-bottom: 0; }
        .text-end { text-align: right; }
        .product-name { font-weight: 700; color: #0f172a; margin-bottom: 3px; }
        .product-meta { font-size: 11px; color: #64748b; }
        .note-box {
            margin-top: 18px;
            border: 1px solid #dbe4ee;
            border-radius: 14px;
            padding: 14px 16px;
            background: #fff;
        }
        .note-box p { margin: 0; color: #475569; line-height: 1.7; }
        .signature-table { margin-top: 28px; }
        .signature-box {
            border-top: 1px solid #cbd5e1;
            padding-top: 10px;
            color: #475569;
            font-size: 11px;
            text-align: center;
        }
        .footer {
            margin-top: 22px;
            text-align: center;
            color: #64748b;
            font-size: 10px;
            line-height: 1.7;
        }
    </style>
</head>
<body>
@php
    $co = (object) config('company');
    $logo = $co->logo_path ? public_path($co->logo_path) : null;
    $contact = array_values(array_filter([
        $co->address,
        $co->city,
        $co->phone ? ('Tel: ' . $co->phone) : null,
        $co->email,
    ]));
@endphp

<div class="document">
    <div class="topbar"></div>

    <table class="header-table">
        <tr>
            <td style="width: 58%;">
                @if($logo && file_exists($logo))
                    <div style="margin-bottom: 10px;">
                        <img src="{{ $logo }}" alt="Logo" style="height: 58px;">
                    </div>
                @endif
                <div class="brand-title">{{ $co->name ?: 'Entreprise' }}</div>
                <div class="brand-meta">
                    @foreach($contact as $line)
                        <div>{{ $line }}</div>
                    @endforeach
                </div>
            </td>
            <td style="width: 42%;">
                <div class="doc-box">
                    <div class="doc-label">Document logistique</div>
                    <div class="doc-title">BON DE LIVRAISON</div>
                    <div class="doc-code">{{ $sale->code }}</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-space"></div>

    <table class="meta-table">
        <tr>
            <td style="width: 50%; padding-right: 8px;">
                <div class="panel">
                    <div class="panel-label">Livre a</div>
                    <div class="panel-title">{{ $sale->client->name }}</div>
                    @if($sale->client->phone)
                        <div class="panel-line">Telephone: {{ $sale->client->phone }}</div>
                    @endif
                    @if($sale->client->email)
                        <div class="panel-line">Email: {{ $sale->client->email }}</div>
                    @endif
                    @if($sale->client->address)
                        <div class="panel-line">Adresse: {{ $sale->client->address }}</div>
                    @endif
                </div>
            </td>
            <td style="width: 50%; padding-left: 8px;">
                <div class="panel panel-muted">
                    <div class="panel-label">Details de livraison</div>
                    <div class="panel-line">Date de vente: <strong>{{ optional($sale->sold_at)->format('d/m/Y') }}</strong></div>
                    <div class="panel-line">Date de livraison: <strong>{{ optional($sale->delivered_at)->format('d/m/Y') ?: 'Non renseignee' }}</strong></div>
                    <div class="panel-line">Transporteur: <strong>{{ $sale->carrier ?: 'Non renseigne' }}</strong></div>
                </div>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Produit</th>
                <th class="text-end">Quantite commandee</th>
                <th class="text-end">Quantite livree</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>
                        <div class="product-name">{{ optional($item->product)->name ?? 'Produit' }}</div>
                        <div class="product-meta">Ref. {{ optional($item->product)->sku ?? '-' }}</div>
                    </td>
                    <td class="text-end">{{ $item->qty }}</td>
                    <td class="text-end">{{ $item->delivered_qty }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($sale->notes)
        <div class="note-box">
            <div class="panel-label">Observations</div>
            <p>{{ $sale->notes }}</p>
        </div>
    @endif

    <table class="signature-table">
        <tr>
            <td style="width: 50%; padding-right: 16px;">
                <div class="signature-box">Signature du client</div>
            </td>
            <td style="width: 50%; padding-left: 16px;">
                <div class="signature-box">Signature du livreur / cachet</div>
            </td>
        </tr>
    </table>

    @if(count($contact))
        <div class="footer">{{ implode(' • ', $contact) }}</div>
    @endif
</div>
</body>
</html>
