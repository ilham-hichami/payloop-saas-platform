<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bienvenue</title>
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
                Merci d'avoir choisi <strong>Payloop</strong> ! Votre abonnement est maintenant actif.
            </p>
            
            <!-- Détails abonnement -->
            <div style="background: #f9fafb; border-left: 4px solid #6366f1; padding: 20px; margin: 25px 0; border-radius: 8px;">
                <h3 style="color: #1f2937; margin-top: 0;">📋 Détails de votre abonnement</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Formule :</td>
                        <td style="padding: 8px 0; color: #1f2937; font-weight: bold; text-align: right;">{{ $subscription->name }}</td>
                    </tr>
                    @if($subscription->description)
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Description :</td>
                        <td style="padding: 8px 0; color: #1f2937; text-align: right;">{{ $subscription->description }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Montant :</td>
                        <td style="padding: 8px 0; color: #1f2937; font-weight: bold; text-align: right;">{{ number_format($subscription->amount, 2) }} MAD</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Cycle de facturation :</td>
                        <td style="padding: 8px 0; color: #1f2937; font-weight: bold; text-align: right;">
                            {{ $subscription->billing_cycle === 'monthly' ? 'Mensuel' : 'Annuel' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Date de début :</td>
                        <td style="padding: 8px 0; color: #1f2937; font-weight: bold; text-align: right;">
                            {{ \Carbon\Carbon::parse($subscription->start_date)->format('d/m/Y') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #6b7280;">Date de fin :</td>
                        <td style="padding: 8px 0; color: #1f2937; font-weight: bold; text-align: right;">
                            {{ \Carbon\Carbon::parse($subscription->end_date)->format('d/m/Y') }}
                        </td>
                    </tr>
                </table>
            </div>
            
            <p style="color: #6b7280; font-size: 14px; line-height: 1.6;">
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