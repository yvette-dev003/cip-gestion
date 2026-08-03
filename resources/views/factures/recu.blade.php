<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 0; }
        .container { padding: 20px; }
        .header-table { width: 100%; border-bottom: 3px solid #1e40af; padding-bottom: 15px; margin-bottom: 20px; }
        .header-table td { vertical-align: middle; }
        .logo-td { width: 30%; }
        .info-td { width: 70%; text-align: right; }
        .info-td h2 { margin: 0 0 5px 0; color: #1e40af; font-size: 18px; }
        .info-td p { margin: 2px 0; font-size: 10px; }
        .titre-recu { text-align: center; margin: 20px 0; }
        .titre-recu h1 { background: #1e40af; color: white; padding: 8px; font-size: 16px; letter-spacing: 2px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table thead { background: #1e40af; color: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        .footer { margin-top: 60px; text-align: right; font-size: 10px; }
        .signature { border-top: 1px solid #333; display: inline-block; padding-top: 5px; margin-top: 40px; }
    </style>
</head>
<body>
<div class="container">

    {{-- EN TETE --}}
    <table class="header-table">
        <tr>
            <td class="logo-td">
                <img src="{{ public_path('images/logo-cip.png') }}" style="width: 80px; height: auto;">
            </td>
            <td class="info-td">
                <h2>CENTRE CIP</h2>
                <p>01 BP 1234 Cotonou, Bénin</p>
                <p>Tel: +229 21 30 00 00</p>
            </td>
        </tr>
    </table>

    {{-- TITRE --}}
    <div class="titre-recu">
        <h1>REÇU DE PAIEMENT</h1>
        <h3>N° {{ $facture->numero_facture }}</h3>
    </div>

    @php
        $dejaPaye = $facture->montant_paye ?? $facture->montant_verse ?? 0;
        $reste = $facture->montant_total - $dejaPaye;
    @endphp

    <p><b>Reçu de:</b> {{ $facture->etudiant->nom }} {{ $facture->etudiant->prenoms }}</p>
    <p><b>Pour:</b> Frais de Formation - {{ $facture->formation->nom }}</p>
    <p><b>Date:</b> {{ now()->format('d/m/Y') }}</p>

    {{-- TABLEAU --}}
    <table>
        <thead>
            <tr>
                <th>Montant Total</th>
                <th>Montant Versé</th>
                <th>Reste à Payer</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ number_format($facture->montant_total) }} FCFA</td>
                <td>{{ number_format($dejaPaye) }} FCFA</td>
                <td>{{ number_format($reste) }} FCFA</td>
                <td>{{ strtoupper($facture->statut) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- SIGNATURE --}}
    <div class="footer">
        <div class="signature">Signature et Cachet du Centre</div>
    </div>

</div>
</body>
</html>