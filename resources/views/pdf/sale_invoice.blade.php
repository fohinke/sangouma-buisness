<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture {{ $sale->code }}</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; margin: 0; }
        .document { position: relative; }
        .topbar { height: 10px; background: #0f766e; border-radius: 999px; margin-bottom: 18px; }
        .header-table, .meta-table, .totals-table, .signature-table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: top; }
        .brand-title { font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .brand-meta { font-size: 11px; color: #475569; line-height: 1.6; }
        .doc-box {
            text-align: right;
            background: #f8fafc;
            border: 1px solid #dbe4ee;
            border-radius: 14px;
            padding: 14px 16px;
        }
        .doc-label { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #64748b; }
        .doc-title { font-size: 28px; font-weight: 800; color: #0f172a; margin: 6px 0 2px; }
        .doc-code { font-size: 13px; color: #0f172a; font-weight: 700; }
        .status {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .status-paid { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .status-due { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .section-space { height: 16px; }
        .meta-table td { width: 50%; vertical-align: top; }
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
        .kpi-strip {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin: 18px -10px 0;
        }
        .kpi-card {
            border: 1px solid #dbe4ee;
            border-radius: 14px;
            background: #f8fafc;
            padding: 12px 14px;
        }
        .kpi-label { font-size: 10px; text-transform: uppercase; letter-spacing: .08em; color: #64748b; margin-bottom: 4px; }
        .kpi-value { font-size: 16px; font-weight: 800; color: #0f172a; }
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
            vertical-align: top;
        }
        .items tbody tr:nth-child(even) td { background: #f8fafc; }
        .items tbody tr:last-child td { border-bottom: 0; }
        .text-end { text-align: right; }
        .product-name { font-weight: 700; color: #0f172a; margin-bottom: 3px; }
        .product-meta { font-size: 11px; color: #64748b; }
        .totals-wrap { margin-top: 18px; }
        .totals-table { margin-left: auto; width: 310px; }
        .totals-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-table td:first-child { color: #64748b; }
        .totals-table tr.total td {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            border-top: 2px solid #0f172a;
            border-bottom: 0;
        }
        .notes {
            margin-top: 18px;
            border: 1px solid #dbe4ee;
            border-radius: 14px;
            padding: 14px 16px;
            background: #fff;
        }
        .notes p { margin: 0; color: #475569; line-height: 1.7; }
        .signature-table { margin-top: 26px; }
        .signature-box {
            border-top: 1px solid #cbd5e1;
            padding-top: 10px;
            color: #475569;
            font-size: 11px;
            text-align: center;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            color: #64748b;
            font-size: 10px;
            line-height: 1.7;
        }
        .watermark {
            position: fixed;
            top: 38%;
            left: 8%;
            right: 8%;
            text-align: center;
            font-size: 72px;
            font-weight: 800;
            color: rgba(15, 118, 110, 0.08);
            transform: rotate(-12deg);
            z-index: -1;
        }
    </style>
</head>
<body>
@php
    $co = (object) config('company');
    $logo = $co->logo_path ? public_path($co->logo_path) : null;
    $paid = (float) $sale->payments->sum('amount');
    $rest = max(0, (float) ($sale->total_ttc ?? 0) - $paid);
    $contact = array_values(array_filter([
        $co->address,
        $co->city,
        $co->phone ? ('Tel: ' . $co->phone) : null,
        $co->email,
    ]));
@endphp

<div class="document">
    @if($rest <= 0)
        <div class="watermark">PAYEE</div>
    @endif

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
                    <div class="doc-label">Document commercial</div>
                    <div class="doc-title">FACTURE</div>
                    <div class="doc-code">{{ $sale->code }}</div>
                    <div class="status {{ $rest <= 0 ? 'status-paid' : 'status-due' }}">
                        {{ $rest <= 0 ? 'Reglee' : 'Solde restant' }}
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-space"></div>

    <table class="meta-table">
        <tr>
            <td style="padding-right: 8px;">
                <div class="panel">
                    <div class="panel-label">Facture a</div>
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
            <td style="padding-left: 8px;">
                <div class="panel panel-muted">
                    <div class="panel-label">Informations</div>
                    <div class="panel-line">Date de vente: <strong>{{ optional($sale->sold_at)->format('d/m/Y') }}</strong></div>
                    <div class="panel-line">Nombre d'articles: <strong>{{ $sale->items->count() }}</strong></div>
                    <div class="panel-line">Quantite totale: <strong>{{ (int) $sale->items->sum('qty') }}</strong></div>
                </div>
            </td>
        </tr>
    </table>

    <table class="kpi-strip">
        <tr>
            <td>
                <div class="kpi-card">
                    <div class="kpi-label">Total TTC</div>
                    <div class="kpi-value">{{ number_format((float) $sale->total_ttc, 2, ',', ' ') }} GNF</div>
                </div>
            </td>
            <td>
                <div class="kpi-card">
                    <div class="kpi-label">Paye</div>
                    <div class="kpi-value">{{ number_format($paid, 2, ',', ' ') }} GNF</div>
                </div>
            </td>
            <td>
                <div class="kpi-card">
                    <div class="kpi-label">Reste</div>
                    <div class="kpi-value">{{ number_format($rest, 2, ',', ' ') }} GNF</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Produit</th>
                <th class="text-end">Quantite</th>
                <th class="text-end">Prix unitaire</th>
                <th class="text-end">Sous-total</th>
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
                    <td class="text-end">{{ number_format((float) $item->unit_price, 2, ',', ' ') }} GNF</td>
                    <td class="text-end">{{ number_format((float) $item->subtotal, 2, ',', ' ') }} GNF</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-wrap">
        <table class="totals-table">
            <tr>
                <td>Total HT</td>
                <td class="text-end">{{ number_format((float) ($sale->total_ht ?? $sale->total_ttc), 2, ',', ' ') }} GNF</td>
            </tr>
            <tr>
                <td>Paye</td>
                <td class="text-end">{{ number_format($paid, 2, ',', ' ') }} GNF</td>
            </tr>
            <tr>
                <td>Reste</td>
                <td class="text-end">{{ number_format($rest, 2, ',', ' ') }} GNF</td>
            </tr>
            <tr class="total">
                <td>Total TTC</td>
                <td class="text-end">{{ number_format((float) $sale->total_ttc, 2, ',', ' ') }} GNF</td>
            </tr>
        </table>
    </div>

    @if($sale->notes)
        <div class="notes">
            <div class="panel-label">Notes</div>
            <p>{{ $sale->notes }}</p>
        </div>
    @endif

    <table class="signature-table">
        <tr>
            <td style="width: 50%; padding-right: 16px;">
                <div class="signature-box">Signature client</div>
            </td>
            <td style="width: 50%; padding-left: 16px;">
                <div class="signature-box">Signature et cachet</div>
            </td>
        </tr>
    </table>

    @if(count($contact))
        <div class="footer">{{ implode(' • ', $contact) }}</div>
    @endif
</div>
</body>
</html>
