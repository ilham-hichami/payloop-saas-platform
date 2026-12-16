<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial, sans-serif; background:#f9fafb; padding:40px; color:#172033;">

    <div style="max-width:600px; margin:auto; background:white; border-radius:12px; padding:35px; border:1px solid #e5e7eb;">

        <h1 style="color:#7c3aed; margin-top:0;">PAYLOOP</h1>

        <h2 style="margin-bottom:10px;">Bonjour {{ $client->first_name }},</h2>

        <p style="color:#4b5563; line-height:1.6;">
            Une nouvelle facture a été créée pour votre abonnement.
            Merci de procéder au paiement avant la date d'échéance.
        </p>

        <!-- DÉTAILS FACTURE -->
        <div style="background:#f5f0ff; border-radius:10px; padding:20px; margin:25px 0;">
            <p style="margin:0 0 10px;"><strong>N° Facture :</strong> {{ $invoice->invoice_number }}</p>
            <p style="margin:0 0 10px;"><strong>Montant :</strong> {{ number_format($invoice->total, 2) }} DH</p>
            <p style="margin:0 0 10px;"><strong>Date d'émission :</strong> {{ $invoice->issue_date->format('d/m/Y') }}</p>
            <p style="margin:0;"><strong>Date d'échéance :</strong> {{ $invoice->due_date->format('d/m/Y') }}</p>
        </div>

        <!-- BOUTON PAYER -->
        <div style="text-align:center; margin:30px 0;">
            <a href="{{ $paymentUrl }}"
               style="background:#7c3aed; color:white; padding:14px 30px; border-radius:8px; text-decoration:none; font-weight:600; display:inline-block; font-size:15px;">
                💳 Payer maintenant
            </a>
        </div>

        <!-- LIEN BRUT -->
        <p style="color:#6b7280; font-size:13px; line-height:1.6;">
            Ou copiez ce lien dans votre navigateur :<br>
            <a href="{{ $paymentUrl }}" style="color:#7c3aed; word-break:break-all;">{{ $paymentUrl }}</a>
        </p>

        <p style="color:#6b7280; font-size:13px; margin-top:30px;">
            Si vous avez déjà payé, ignorez cet email.
        </p>

        <p style="margin-top:30px;">
            Cordialement,<br>
            <strong style="color:#7c3aed;">L'équipe PAYLOOP</strong>
        </p>

    </div>

</body>
</html>