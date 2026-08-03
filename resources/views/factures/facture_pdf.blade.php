<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 0; }
        .container { padding: 20px; }
        
        /* EN-TETE */
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #1e40af; padding-bottom: 15px; margin-bottom: 20px; }
        .logo { width: 80px; }
        .centre-info { text-align: right; }
        .centre-info h2 { margin: 0; color: #1e40af; font-size: 18px; }
        .centre-info p { margin: 2px 0; font-size: 10px; }

        /* TITRE FACTURE */
        .titre-facture { text-align: center; margin: 20px 0; }
        .titre-facture h1 { background: #1e40af; color: white; padding: 8px; font-size: 16px; letter-spacing: 2px; }
        .titre-facture h3 { margin: 5px 0; color: #1e40af; }

        /* INFOS CLIENT */
        .infos { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .box { border: 1px solid #ddd; padding: 10px; width: 48%; border-radius: 5px; }
        .box h4 { background: #f3f4f6; padding: 5px; margin: -10px -10px 10px -10px; font-size: 12px; color: #1e40af; }

        /* TABLEAU */
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table thead { background: #1e40af; color: white; }
        th, td { padding: 10px; border: 1px solid #ddd; }
        .text-right { text-align: right; }
        .total-row { background: #eff6ff; font-weight: bold; font-size: 12px; }

        .header-table { width: 100%; border-bottom: 3px solid #1e40af; padding-bottom: 15px; margin-bottom: 20px; }
        .header-table td { vertical-align: middle; } /* CETTE LIGNE ALiGNE AU CENTRE */
        .logo-td { width: 30%; }
        .info-td { width: 70%; text-align: right; }
        .info-td h2 { margin: 0 0 5px 0; color: #1e40af; font-size: 18px; }
        .info-td p { margin: 2px 0; font-size: 10px; }
        /* PIED DE PAGE */
        .footer { margin-top: 40px; border-top: 1px solid #ddd; padding-top: 10px; font-size: 9px; text-align: center; color: #666; }
        .statut { display: inline-block; padding: 5px 15px; border-radius: 20px; font-weight: bold; }
        .statut-partiel { background: #fef3c7; color: #92400e; }
        .statut-paye { background: #d1fae5; color: #065f46; }
        .statut-non_paye { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
<div class="container">

    {{-- EN TETE AVEC TABLEAU - 100% FIABLE POUR PDF --}}
    <table class="header-table">
        <tr>
            <td class="logo-td">
                <img src="{{ public_path('images/logo-cip.png') }}" style="width: 80px; height: auto;">
            </td>
            <td class="info-td">
                <h2>CENTRE CIP</h2>
                <p>01 BP 1234 Cotonou, Bénin</p>
                <p>Tel: +229 21 30 00 00 | Email: contact@cip.bj</p>
                <p>IFU: 123456789</p>
            </td>
        </tr>
    </table>

    {{-- TITRE --}}
    <div class="titre-facture">
        <h1>FACTURE</h1>
        <h3>N° {{ $facture->numero_facture }}</h3>
    </div>

    {{-- INFOS --}}
    @php
        $dejaPaye = $facture->montant_paye ?? $facture->montant_verse ?? 0;
        $reste = $facture->montant_total - $dejaPaye;
    @endphp
    <div class="infos">
        <div class="box">
            <h4>FACTURÉ À</h4>
            <b>{{ $facture->etudiant->nom }} {{ $facture->etudiant->prenoms }}</b><br>
            Formation: {{ $facture->formation->nom }}
        </div>
        <div class="box">
            <h4>DÉTAILS FACTURE</h4>
            <b>Date d'émission:</b> {{ $facture->date_emission ? $facture->date_emission->format('d/m/Y') : $facture->created_at->format('d/m/Y') }}<br>
            <b>Date d'échéance:</b> {{ $facture->date_echeance ? \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') : '-' }}<br>
            <b>Statut:</b> <span class="statut statut-{{ $facture->statut }}">{{ strtoupper($facture->statut) }}</span>
        </div>
    </div>

    {{-- TABLEAU --}}
    <table>
        <thead>
            <tr>
                <th>Désignation</th>
                <th class="text-right">Montant Total</th>
                <th class="text-right">Déjà Payé</th>
                <th class="text-right">Reste à Payer</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Frais de Formation - {{ $facture->formation->nom }}</td>
                <td class="text-right">{{ number_format($facture->montant_total) }} FCFA</td>
                <td class="text-right">{{ number_format($dejaPaye) }} FCFA</td>
                <td class="text-right"><b>{{ number_format($reste) }} FCFA</b></td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL À PAYER</td>
                <td class="text-right">{{ number_format($reste) }} FCFA</td>
            </tr>
        </tbody>
    </table>

    {{-- PIED DE PAGE --}}
    <div class="footer">
        Merci pour votre confiance. Cette facture est générée automatiquement par le système de gestion CIP.
        <br>Arrêté par la Direction du Centre CIP.
    </div>

</div>
</body>
</html>