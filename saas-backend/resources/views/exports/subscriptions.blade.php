<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Abonnements</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; padding: 30px; color: #172033; font-size: 12px; }
        .header { border-bottom: 2px solid #7c3aed; padding-bottom: 15px; margin-bottom: 25px; display: flex; justify-content: space-between; }
        .logo { font-size: 24px; font-weight: bold; color: #7c3aed; }
        h1 { font-size: 20px; margin: 15px 0 5px; }
        .subtitle { color: #6b7280; font-size: 13px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #f5f0ff; color: #7c3aed; padding: 10px; text-align: left; font-size: 11px; border-bottom: 2px solid #e9ddff; }
        td { padding: 9px 10px; border-bottom: 1px solid #f0f0f0; font-size: 11px; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #e5e7eb; color: #9ca3af; font-size: 10px; text-align: center; }
        .count { background: #f5f0ff; padding: 8px 15px; border-radius: 20px; color: #7c3aed; font-size: 12px; display: inline-block; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="logo">PAYLOOP</div>
            <div style="color: #6b7280; font-size: 10px;">Gestion des abonnements</div>
        </div>
        <div style="text-align: right; font-size: 10px; color: #6b7280;">
            Généré le {{ $date }}<br>
            {{ $company->name ?? 'N/A' }}
        </div>
    </div>

    <h1>Liste des abonnements</h1>
    <p class="subtitle">
        <span class="count">{{ $subscriptions->count() }} abonnement(s)</span>
    </p>

    <table>
        <thead>
            <tr>
                <th>Client</th>
                <th>Type</th>
                <th>Montant</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subscriptions as $sub)
                <tr>
                    <td>
                        {{ $sub->client ? $sub->client->first_name . ' ' . $sub->client->last_name : '—' }}
                    </td>
                    <td>{{ $sub->name }}</td>
                    <td>{{ $sub->amount }} DH</td>
                    <td>
                        @if ($sub->start_date)
                          {{ $sub->start_date->format('d/m/Y') }}
                         @else
                                —
                            @endif
                    </td>
                    <td>
                            @if ($sub->end_date)
                                {{ $sub->end_date->format('d/m/Y') }}
                            @else
                                —
                            @endif
                    </td>
                    <td>{{ $sub->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        © {{ date('Y') }} PAYLOOP - Document généré automatiquement
    </div>
</body>
</html>