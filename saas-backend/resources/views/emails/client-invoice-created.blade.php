<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Votre facture</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background: white;">
        
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); padding: 30px; text-align: center;">
            <h1 style="color: white; margin: 0; font-size: 28px;">Payloop</h1>
            <p style="color: #e0e7ff; margin: 5px 0 0;">Votre plateforme SaaS</p>
        </div>
        
        <!-- Body -->
        <div style="padding: 40px 30px;">
            <h2 style="color: #1f2937;">Bonjour {{ $client->first_name }} {{ $client->last_name }} 👋</h2>
            
            <p style="color: #4b5563; line-height: 1.6;">
                Une nouvelle facture a été créée pour votre compte.
            </p>
            
            <!-- Détails facture -->
            <div style="background: #f9fafb; border-left: 4px solid #6366f1; padding: 20px; margin: 25px 0; border-radius: 8px;">
                <h3 style="color: #1f2937; margin-top: 0;">🧾 Détails de la facture</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Numéro :</td>
                        <td style="padding: 8px 0; color: #1f2937; font-weight: bold; text-align: right;">{{ $invoice->invoice_number ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Montant :</td>
                        <td style="padding: 8px 0; color: #1f2937; font-weight: bold; text-align: right;">
                            {{ number_format($invoice->amount ?? 0, 2) }} MAD
                        </td>
                    </tr>
                    @if(isset($invoice->due_date))
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Date d'échéance :</td>
                        <td style="padding: 8px 0; color: #1f2937; font-weight: bold; text-align: right;">
                            {{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}
                        </td>
                    </tr>
                    @endif
                    @if(isset($invoice->description))
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Description :</td>
                        <td style="padding: 8px 0; color: #1f2937; text-align: right;">{{ $invoice->description }}</td>
                    </tr>
                    @endif
                </table>
            </div>
            
            <!-- Bouton Payer -->
            @if(isset($paymentUrl))
            <div style="text-align: center; margin: 35px 0;">
                <a href="{{ $paymentUrl }}" 
                   style="background: #6366f1; color: white; padding: 14px 40px; text-decoration: none; border-radius: 8px; display: inline-block; font-weight: bold;">
                    💳 Payer maintenant
                </a>
            </div>
            
            <p style="color: #6b7280; font-size: 13px; text-align: center;">
                Ou copiez ce lien :<br>
                <span style="word-break: break-all; color: #6366f1;">{{ $paymentUrl }}</span>
            </p>
            @endif
            
            <p style="color: #6b7280; font-size: 14px; line-height: 1.6; margin-top: 30px;">
                Si vous avez des questions, n'hésitez pas à nous contacter à 
                <a href="mailto:payloop080@gmail.com" style="color: #6366f1;">payloop080@gmail.com</a>
            </p>
        </div>
        
        <!-- Footer -->
        <div style="background: #f9fafb; padding: 20px; text-align: center; border-top: 1px solid #e5e7eb;">
            <p style="color: #9ca3af; font-size: 12px; margin: 0;">
                © {{ date('Y') }} Payloop. Tous droits réservés.
            </p>
        </div>
        
    </div>
</body>
</html>