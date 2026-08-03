<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Facture {{ $facture->numero_facture }}</title>

<style>
    body{
        font-family: DejaVu Sans, sans-serif;
        font-size:13px;
        color:#333;
    }

    .header{
        border-bottom:4px solid #1E40AF;
        padding-bottom:15px;
        margin-bottom:25px;
    }

    .logo{
        width:80px;
        float:left;
    }

    .titre{
        text-align:right;
    }

    .titre h1{
        margin:0;
        color:#1E40AF;
        font-size:24px;
    }

    .titre h2{
        margin:5px 0;
        color:#555;
        font-size:15px;
    }

    .clear{
        clear:both;
    }

    .bloc{
        width:48%;
        display:inline-block;
        vertical-align:top;
    }

    .box{
        border:1px solid #d1d5db;
        background:#f8fafc;
        padding:12px;
        border-radius:6px;
    }

    .box h3{
        margin-top:0;
        color:#1E40AF;
        border-bottom:1px solid #ddd;
        padding-bottom:5px;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:25px;
    }

    th{
        background:#1E40AF;
        color:white;
        padding:10px;
        font-size:13px;
    }

    td{
        border:1px solid #ddd;
        padding:10px;
    }

    .right{
        text-align:right;
    }

    .center{
        text-align:center;
    }

    .resume{
        margin-top:25px;
        width:45%;
        float:right;
    }

    .resume td{
        padding:8px;
    }

    .resume tr:last-child{
        background:#1E40AF;
        color:white;
        font-weight:bold;
    }

    .footer{
        margin-top:120px;
    }

    .signature{
        width:45%;
        text-align:center;
        float:right;
    }

    .merci{
        margin-top:40px;
        text-align:center;
        font-style:italic;
        color:#666;
    }

</style>

</head>
<body>

<div class="header">

    <img src="{{ public_path('images/logo-cip.png') }}" class="logo">

    <div class="titre">
        <h1>FACTURE</h1>
        <h2>N° {{ $facture->numero_facture }}</h2>
    </div>

    <div class="clear"></div>

</div>

<div class="bloc">

    <div class="box">

        <h3>CLINIC INFORMATIQUE PLUS</h3>

        <p><strong>Centre de Formation Professionnelle</strong></p>

        <p>Cotonou - Bénin</p>

        <p>Tél : +229 XX XX XX XX</p>

        <p>Email : contact@cip.com</p>

    </div>

</div>

<div class="bloc" style="float:right;">

    <div class="box">

        <h3>Informations Étudiant</h3>

        <p><strong>Nom :</strong>
            {{ $facture->etudiant->nom }}
            {{ $facture->etudiant->prenoms }}
        </p>

        <p><strong>Matricule :</strong>
            {{ $facture->etudiant->matricule }}
        </p>

        <p><strong>Formation :</strong>
            {{ $facture->formation->nom }}
        </p>

        <p><strong>Date :</strong>
            {{ now()->format('d/m/Y') }}
        </p>

    </div>

</div>

<div style="clear:both"></div>

<table>

<thead>

<tr>

<th>Désignation</th>

<th>Qté</th>

<th>Prix</th>

<th>Total</th>

</tr>

</thead>

<tbody>

<tr>

<td>
Formation :
{{ $facture->formation->nom }}
</td>

<td class="center">1</td>

<td class="right">
{{ number_format($facture->montant_total) }} FCFA
</td>

<td class="right">
{{ number_format($facture->montant_total) }} FCFA
</td>

</tr>

</tbody>

</table>

<table class="resume">

<tr>

<td>Montant total</td>

<td class="right">
{{ number_format($facture->montant_total) }} FCFA
</td>

</tr>

<tr>

<td>Montant versé</td>

<td class="right">
{{ number_format($facture->montant_paye) }} FCFA
</td>

</tr>

<tr>

<td>Reste à payer</td>

<td class="right">
{{ number_format($facture->montant_restant) }} FCFA
</td>

</tr>

<tr>

<td>Statut</td>

<td class="right">
{{ strtoupper($facture->statut) }}
</td>

</tr>

</table>

<div style="clear:both"></div>

@if($facture->paiements->count())

<h3 style="margin-top:40px;color:#1E40AF;">
Historique des paiements
</h3>

<table>

<thead>

<tr>

<th>Date</th>

<th>Mode</th>

<th>Montant</th>

</tr>

</thead>

<tbody>

@foreach($facture->paiements as $paiement)

<tr>

<td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>

<td>{{ ucfirst($paiement->mode_paiement) }}</td>

<td class="right">
{{ number_format($paiement->montant) }} FCFA
</td>

</tr>

@endforeach

</tbody>

</table>

@endif

<div class="footer">

<div class="signature">

Signature et Cachet

<br><br><br><br>

_________________________

</div>

</div>

<div class="merci">

Merci de votre confiance.<br>

Clinic Informatique Plus

</div>

</body>
</html>