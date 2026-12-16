<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial, sans-serif; background:#f9fafb; padding:40px; color:#172033;">

    <div style="max-width:600px; margin:auto; background:white; border-radius:12px; padding:35px; border:1px solid #e5e7eb;">

        <h1 style="color:#7c3aed; margin-top:0;">PAYLOOP</h1>

        <h2>Bonjour {{ $client->first_name }},</h2>

        <p style="color:#4b5563; line-height:1.6;">
            ✅ Votre paiement a été confirmé avec succès.
        </p>

        <div style="background:#dcfce7; border-radius:10px; padding:20px; margin:25px 0; border:1px solid #86efac;">
            <p style="margin:0 0 10px; color:#15803d;"><strong>✅ Paiement confirmé</strong></p>
            <p style="margin:0 0 10px;"><strong>N° Facture :</strong> {{ $invoice->invoice_number }}</p>
            <p style="margin:0 0 10px;"><strong>Montant :</strong> {{ number_format($payment->amount, 2) }} DH</p>
            <p style="margin:0 0 10px;"><strong>Méthode :</strong> {{ $payment->method }}</p>
            <p style="margin:0;"><strong>Date :</strong> {{ $payment->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <p style="color:#6b7280; font-size:13px;">
            Merci pour votre confiance.
        </p>

        <p style="margin-top:30px;">
            Cordialement,<br>
            <strong style="color:#7c3aed;">L'équipe PAYLOOP</strong>
        </p>

    </div>

</body>
</html>