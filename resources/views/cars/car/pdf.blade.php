<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            background: #fff;
            color: #111;
            font-size: 13px;
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #f97316;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand span { color: #f97316; }

        .plate {
            background: #facc15;
            color: #000;
            font-weight: 800;
            font-size: 20px;
            padding: 6px 16px;
            border-radius: 6px;
            letter-spacing: 3px;
            border: 2px solid #eab308;
        }

        .car-title {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .car-price {
            font-size: 22px;
            font-weight: 700;
            color: #f97316;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6b7280;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e5e7eb;
        }

        .specs-grid {
            display: table;
            width: 100%;
            margin-bottom: 28px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        .spec-row {
            display: table-row;
        }

        .spec-row:nth-child(even) .spec-label,
        .spec-row:nth-child(even) .spec-value {
            background: #f9fafb;
        }

        .spec-label, .spec-value {
            display: table-cell;
            padding: 10px 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .spec-label {
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 40%;
            font-weight: 600;
        }

        .spec-value {
            font-weight: 600;
            color: #111;
        }

        .tags-wrap {
            margin-bottom: 28px;
        }

        .tag {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin: 3px 3px 3px 0;
            border: 1px solid #e5e7eb;
            background: #f3f4f6;
            color: #374151;
        }

        .footer {
            margin-top: 40px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #9ca3af;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .status-active { background: #d1fae5; color: #065f46; }
        .status-sold   { background: #f3f4f6; color: #6b7280; }
    </style>x
</head>
<body>

<div class="header">
    <div>
        <div class="brand">AUTO<span>MARKT</span></div>
        <div style="color:#6b7280; font-size:11px; margin-top:4px;">Voertuigblad — aangeboden door {{ $car->user->name }}</div>
    </div>
    <div class="plate">{{ $car->license_plate }}</div>
</div>

<div>
        <span class="status-badge {{ $car->isSold() ? 'status-sold' : 'status-active' }}">
            {{ $car->isSold() ? 'Verkocht' : 'Te koop' }}
        </span>
    <div class="car-title">{{ $car->make }} {{ $car->model }}</div>
    <div class="car-price">€ {{ number_format($car->price, 0, ',', '.') }}</div>
</div>

<div class="section-title">Voertuiggegevens</div>
<div class="specs-grid">
    @php
        $specs = [
            ['Merk',           $car->make],
            ['Model',          $car->model],
            ['Bouwjaar',       $car->production_year ?? '—'],
            ['Kleur',          $car->color ?? '—'],
            ['Kilometerstand', number_format($car->mileage, 0, ',', '.') . ' km'],
            ['Zitplaatsen',    $car->seats ?? '—'],
            ['Deuren',         $car->doors ?? '—'],
            ['Gewicht',        $car->weight ? $car->weight . ' kg' : '—'],
            ['Kenteken',       $car->license_plate],
            ['Aangeboden op',  $car->created_at->format('d-m-Y')],
        ];
    @endphp
    @foreach($specs as [$label, $value])
        <div class="spec-row">
            <div class="spec-label">{{ $label }}</div>
            <div class="spec-value">{{ $value }}</div>
        </div>
    @endforeach
</div>

@if($car->tags->isNotEmpty())
    <div class="tags-wrap">
        <div class="section-title">Kenmerken</div>
        @foreach($car->tags as $tag)
            <span class="tag">{{ $tag->name }}</span>
        @endforeach
    </div>
@endif

<div class="footer">
    <span>AUTOMARKT — automarkt.nl</span>
    <span>Gegenereerd op {{ now()->format('d-m-Y H:i') }}</span>
</div>
</body>
</html>
