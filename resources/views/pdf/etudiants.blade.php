<!DOCTYPE html>
<html>
<head>
    <title>Liste Etudiants</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>LISTE DES ETUDIANTS - CIP</h2>
    <p>Date: {{ date('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénoms</th>
                <th>Filière</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($etudiants as $etudiant)
            <tr>
                <td>{{ $etudiant->matricule }}</td>
                <td>{{ $etudiant->nom }}</td>
                <td>{{ $etudiant->prenoms }}</td>
                <td>{{ $etudiant->filiere }}</td>
                <td>{{ $etudiant->statut }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>