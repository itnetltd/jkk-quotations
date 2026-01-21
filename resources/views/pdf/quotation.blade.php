<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quotation {{ $q->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        .header { width: 100%; margin-bottom: 10px; }
        .row { display: table; width: 100%; }
        .col { display: table-cell; vertical-align: top; }
        .right { text-align: right; }
        .muted { color: #666; }
        .box { border: 1px solid #ddd; padding: 8px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px; }
        th { background: #f5f5f5; text-align: left; }
        .totals td { border: none; padding: 4px; }
        .signature { margin-top: 30px; }
        .line { border-top: 1px solid #333; width: 200px; margin-top: 30px; }
    </style>
</head>
<body>

<div class="header row">
    <div class="col" style="width: 25%;">
        @if($s->logo_path)
            <img src="{{ public_path('storage/'.$s->logo_path) }}" style="max-width:140px;">
        @endif
    </div>
    <div class="col right" style="width: 75%;">
        <div style="font-size: 16px; font-weight: bold;">{{ $s->company_name }}</div>
        <div class="muted">
            @if($s->phone) Tel: {{ $s->phone }} <br>@endif
            @if($s->email) Email: {{ $s->email }} <br>@endif
            @if($s->bank_name) {{ $s->bank_name }} @endif
            @if($s->bank_account_1) | Acct: {{ $s->bank_account_1 }} @endif
            @if($s->bank_account_2) | {{ $s->bank_account_2 }} @endif
            @if($s->swift_code) | SWIFT: {{ $s->swift_code }} @endif
        </div>
    </div>
</div>

<div class="row" style="margin-bottom: 10px;">
    <div class="col box" style="width: 55%; padding: 10px;">
        <div><b>TO:</b> {{ $q->to_label }}</div>
        @if($q->ref)<div><b>REF:</b> {{ $q->ref }}</div>@endif
        @if($q->attn)<div><b>ATTN:</b> {{ $q->attn }}</div>@endif
        <div><b>Client:</b> {{ $q->client->name }}</div>
    </div>
    <div class="col" style="width: 2%;"></div>
    <div class="col box" style="width: 43%; padding: 10px;">
        <div><b>QTN No:</b> {{ $q->number }}</div>
        <div><b>Date:</b> {{ $q->date->format('d/m/Y') }}</div>
        <div><b>Currency:</b> {{ $q->currency }}</div>
        <div><b>Status:</b> {{ strtoupper(str_replace('_',' ', $q->status)) }}</div>
    </div>
</div>

<table>
    <thead>
    <tr>
        <th style="width: 6%;">No</th>
        <th>Description</th>
        <th style="width: 14%;">Qty/SQM</th>
        <th style="width: 15%;">U.P</th>
        <th style="width: 18%;">Total</th>
    </tr>
    </thead>
    <tbody>
    @foreach($q->items as $item)
        <tr>
            <td>{{ $item->line_no }}</td>
            <td>{{ $item->description }}</td>
            <td class="right">{{ number_format((float)$item->qty, 2) }}</td>
            <td class="right">{{ number_format((float)$item->unit_price, 2) }}</td>
            <td class="right">{{ number_format((float)$item->line_total, 2) }} {{ $q->currency }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="row" style="margin-top: 10px;">
    <div class="col" style="width: 60%;">
        <div><b>Amount in words:</b> {{ $q->amount_in_words }}</div>
    </div>
    <div class="col" style="width: 40%;">
        <table class="totals">
            <tr>
                <td class="right"><b>Sub Total:</b></td>
                <td class="right">{{ number_format((float)$q->subtotal, 2) }} {{ $q->currency }}</td>
            </tr>
            <tr>
                <td class="right"><b>VAT ({{ number_format((float)$q->vat_rate, 0) }}%):</b></td>
                <td class="right">{{ number_format((float)$q->vat_amount, 2) }} {{ $q->currency }}</td>
            </tr>
            <tr>
                <td class="right"><b>GRAND TOTAL:</b></td>
                <td class="right"><b>{{ number_format((float)$q->grand_total, 2) }} {{ $q->currency }}</b></td>
            </tr>
        </table>
    </div>
</div>

<div class="signature row">
    <div class="col" style="width: 50%;">
        <div class="line"></div>
        <div><b>Receiver Signature</b></div>
    </div>
    <div class="col" style="width: 50%;" class="right">
        <div class="line" style="margin-left:auto;"></div>
        <div class="right"><b>Authorized Signatory</b></div>
    </div>
</div>

<div class="muted" style="margin-top: 10px;">
    Computer Generated Quotation - No signature required (optional)
</div>

</body>
</html>
