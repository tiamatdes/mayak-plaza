<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Договор {{ $contract->number }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; margin: 40px; color: #0F172A; }
        h1 { color: #00B4D8; border-bottom: 2px solid #7B3FE4; padding-bottom: 10px; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin: 20px 0; }
        .label { font-weight: bold; color: #4F46E5; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 8px; border-bottom: 1px solid #E0F2FE; }
        .total { font-size: 1.2em; color: #7B3FE4; font-weight: bold; }
        .footer { margin-top: 40px; text-align: center; color: #64748b; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>БЦ «Маяк-Плаза»</h1>
        <p>Договор аренды № {{ $contract->number }}</p>
    </div>

    <div class="section">
        <p><span class="label">Арендатор:</span> {{ $contract->tenant->name }} ({{ $contract->tenant->company }})</p>
        <p><span class="label">Email:</span> {{ $contract->tenant->email }}</p>
        <p><span class="label">ИНН:</span> {{ $contract->tenant->inn ?? '—' }}</p>
    </div>

    <div class="section">
        <p><span class="label">Помещение:</span> {{ $contract->property->name }} ({{ $contract->property->number }})</p>
        <p><span class="label">Этаж:</span> {{ $contract->property->floor }}</p>
        <p><span class="label">Площадь:</span> {{ $contract->property->area }} м²</p>
    </div>

    <table>
        <tr>
            <td class="label">Период аренды</td>
            <td>{{ $contract->start_date->format('d.m.Y') }} — {{ $contract->end_date->format('d.m.Y') }}</td>
        </tr>
        <tr>
            <td class="label">Сумма аренды</td>
            <td>{{ number_format($contract->amount, 2, ',', ' ') }} ₽</td>
        </tr>
        <tr>
            <td class="label">Доп. услуги</td>
            <td>{{ number_format($contract->extra_services, 2, ',', ' ') }} ₽</td>
        </tr>
        @if($contract->extra_services_description)
        <tr>
            <td class="label">Описание услуг</td>
            <td>{{ $contract->extra_services_description }}</td>
        </tr>
        @endif
        <tr>
            <td class="label">Итого</td>
            <td class="total">{{ number_format($contract->total_amount, 2, ',', ' ') }} ₽</td>
        </tr>
        <tr>
            <td class="label">Статус</td>
            <td>{{ $contract->status }}</td>
        </tr>
    </table>

    @if($contract->notes)
    <div class="section">
        <p class="label">Примечания:</p>
        <p>{{ $contract->notes }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Бизнес-центр «Маяк-Плаза» | Документ сформирован {{ now()->format('d.m.Y H:i') }}</p>
    </div>
</body>
</html>
