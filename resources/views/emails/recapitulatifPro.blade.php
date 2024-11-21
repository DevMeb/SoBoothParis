<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Récapitulatif de votre demande</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 600px;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    h1 {
      font-size: 24px;
      color: #333;
    }
    ul {
      list-style-type: none;
      padding: 0;
    }
    ul li {
      margin-bottom: 8px;
      font-size: 16px;
    }
    .section-title {
      font-size: 18px;
      color: #555;
      margin-top: 20px;
    }
    .label {
      font-weight: bold;
      color: #333;
    }
    .footer {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #777;
    }
  </style>
</head>
<body>
  <div class="container">
  <h1>Devis PRO N°{{ $data['id'] }}</h1>

    <p class="section-title"><strong>Informations personnelles :</strong></p>
    <ul>
      <li><span class="label">Nom :</span> {{ $data['last_name'] }}</li>
      <li><span class="label">Prénom :</span> {{ $data['first_name'] }}</li>
      <li><span class="label">Email :</span> {{ $data['email'] }}</li>
      <li><span class="label">Numéro de téléphone :</span> {{ $data['phone'] }}</li>
      <li><span class="label">Nom de l'établissement :</span> {{ $data['institution_name'] }}</li>
      <li><span class="label">Fonction au sein de l'établissement :</span> {{ $data['role'] }}</li>
    </ul>

    <p class="section-title"><strong>Détails de l'événement :</strong></p>
    <ul>
      <li><span class="label">Lieu de l'événement :</span> {{ $data['event_location'] }}</li>
      <li><span class="label">Date de l'événement :</span> {{ \Carbon\Carbon::parse($data['event_date'])->format('d/m/Y') }}</li>
      <li><span class="label">Adresse :</span> {{ $data['address'] }}</li>
      <li><span class="label">Ville :</span> {{ $data['city'] }}</li>
      <li><span class="label">Code postal :</span> {{ $data['postal_code'] }}</li>
      <li><span class="label">Nombre d'invités :</span> {{ $data['guests_number'] }}</li>
      <li><span class="label">Type d'événement :</span> {{ $data['event_type'] }}</li>
      <li><span class="label">Heure de début :</span> {{ $data['start_time'] }}</li>
      <li><span class="label">Heure de fin :</span> {{ $data['end_time'] }}</li>
    </ul>

    <p class="section-title"><strong>Besoins spécifiques :</strong></p>
    <ul>
      <li><span class="label">Prestation souhaitée :</span> {{ $data['service'] }}</li>
      <li><span class="label">Objectif de l'animation :</span> {{ $data['objective'] }}</li>
      <li><span class="label">Budget :</span> {{ $data['budget'] }} €</li>
      <li><span class="label">Format souhaité :</span> {{ $data['format'] }}</li>
      <li><span class="label">Demande particulière :</span>   
        {{ isset($data['special_request']) ? $data['special_request'] : 'Aucune demande particulière' }}
      </li>
    </ul>

    <p>Nous vous remercions pour votre demande. Notre équipe vous contactera prochainement pour en discuter plus en détail.</p>

    <div class="footer">
      <p>Cordialement,</p>
      <p>L'équipe {{ config('app.name') }}</p>
    </div>
  </div>
</body>
</html>
