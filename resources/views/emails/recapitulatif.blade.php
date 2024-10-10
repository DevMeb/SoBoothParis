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
    <h1>Récapitulatif de votre demande</h1>

    <p class="section-title"><strong>Informations personnelles :</strong></p>
    <ul>
      <li><span class="label">Nom :</span> {{ $data['information']['lastName'] }}</li>
      <li><span class="label">Prénom :</span> {{ $data['information']['firstName'] }}</li>
      <li><span class="label">Email :</span> {{ $data['information']['email'] }}</li>
      <li><span class="label">Numéro de téléphone :</span> {{ $data['information']['phone'] }}</li>
      <li><span class="label">Nom de l'établissement :</span> {{ $data['information']['institutionName'] }}</li>
      <li><span class="label">Fonction au sein de l'établissement :</span> {{ $data['information']['role'] }}</li>
    </ul>

    <p class="section-title"><strong>Détails de l'événement :</strong></p>
    <ul>
      <li><span class="label">Lieu de l'événement :</span> {{ $data['eventDetails']['eventLocation'] }}</li>
      <li><span class="label">Date de l'événement :</span> {{ \Carbon\Carbon::parse($data['eventDetails']['eventDate'])->format('d/m/Y') }}</li>
      <li><span class="label">Adresse :</span> {{ $data['eventDetails']['address'] }}</li>
      <li><span class="label">Ville :</span> {{ $data['eventDetails']['city'] }}</li>
      <li><span class="label">Code postal :</span> {{ $data['eventDetails']['postalCode'] }}</li>
      <li><span class="label">Nombre d'invités :</span> {{ $data['eventDetails']['guestsNumber'] }}</li>
      <li><span class="label">Type d'événement :</span> {{ $data['eventDetails']['eventType'] }}</li>
      <li><span class="label">Heure de début :</span> {{ $data['eventDetails']['startTime'] }}</li>
      <li><span class="label">Heure de fin :</span> {{ $data['eventDetails']['endTime'] }}</li>
    </ul>

    <p class="section-title"><strong>Besoins spécifiques :</strong></p>
    <ul>
      <li><span class="label">Prestation souhaitée :</span> {{ $data['besoins']['service'] }}</li>
      <li><span class="label">Objectif de l'animation :</span> {{ $data['besoins']['objective'] }}</li>
      <li><span class="label">Budget :</span> {{ $data['besoins']['budget'] }} €</li>
      <li><span class="label">Format souhaité :</span> {{ $data['besoins']['format'] }}</li>
      <li><span class="label">Demande particulière :</span>   
        {{ isset($data['besoins']['specialRequest']) ? $data['besoins']['specialRequest'] : 'Aucune demande particulière' }}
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
