<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Demande de Prix pour Formation</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 20px auto; background-color: #ffffff; border: 1px solid #dddddd;">
        <!-- En-tête -->
        <tr>
            <td style="padding: 20px 30px; background-color: #05b17a;">
                <h1 style="color: #ffffff; margin: 0; font-size: 24px; text-align: center;">
                    Demande de Prix pour Formation
                </h1>
            </td>
        </tr>

        <!-- Formation Demandée -->
        <tr>
            <td style="padding: 20px 30px;">
                <h2 style="color: #003366; font-size: 18px; margin: 0 0 10px 0;">Formation Demandée</h2>
                <p style="color: #444444; margin: 0 0 20px 0; line-height: 1.5;">
                    {{ $formation_name }}
                </p>
            </td>
        </tr>

        <!-- Détails de la Formation -->
        <tr>
            <td style="padding: 0 30px 20px 30px;">
                <h2 style="color: #003366; font-size: 18px; margin: 0 0 10px 0;">Détails de la Formation</h2>
                <div style="background-color: #f9f9f9; padding: 15px; border-radius: 4px;">
                    <p style="color: #444444; margin: 0; line-height: 1.5;">
                        {{ $formation_details }}
                    </p>
                </div>
            </td>
        </tr>

        <!-- Contact -->
        <tr>
            <td style="padding: 0 30px 20px 30px;">
                <h2 style="color: #003366; font-size: 18px; margin: 0 0 10px 0;">Contact du client</h2>
                <p style="color: #444444; margin: 0; line-height: 1.5;">
                    {{ $email }}
                </p>
            </td>
        </tr>

        <!-- Pied de page -->
        <tr>
            <td style="padding: 20px 30px; background-color: #f4f4f4; text-align: center; border-top: 1px solid #dddddd;">
                <p style="color: #666666; margin: 0; font-size: 14px;">
                    Nous vous recontacterons dans les plus brefs délais avec un devis personnalisé.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>