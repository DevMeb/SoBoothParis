<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Récapitulatif demande de devis PARTICULIER</title>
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
    <h1>Devis PARTICULIER</h1>

    <p class="section-title"><strong>Informations personnelles :</strong></p>
    <ul>
      <li><span class="label">Nom :</span> {{ $data['information']['lastName'] }}</li>
      <li><span class="label">Prénom :</span> {{ $data['information']['firstName'] }}</li>
      <li><span class="label">Email :</span> {{ $data['eventDetails']['email'] }}</li>
      <li><span class="label">Numéro de téléphone :</span> {{ $data['information']['phone'] }}</li>
    </ul>

    <p class="section-title"><strong>Détails de l'événement :</strong></p>
    <ul>
      <li><span class="label">Lieu de l'événement :</span> {{ $data['eventDetails']['eventLocation'] }}</li>
      <li><span class="label">Date de l'événement :</span> {{ \Carbon\Carbon::parse($data['eventDetails']['eventDate'])->format('d/m/Y') }}</li>
      <li><span class="label">Adresse :</span> {{ $data['locationEvent']['address'] }}</li>
      <li><span class="label">Ville :</span> {{ $data['locationEvent']['city'] }}</li>
      <li><span class="label">Code postal :</span> {{ $data['locationEvent']['postalCode'] }}</li>
      <li><span class="label">Nombre d'invités :</span> {{ $data['eventDetails']['guestsNumber'] }}</li>
      <li><span class="label">Type d'événement :</span> {{ $data['decouverte']['eventType'] }}</li>
      <li><span class="label">Heure de début :</span> {{ $data['locationEvent']['startTime'] }}</li>
    </ul>

    <p class="section-title"><strong>Besoins spécifiques :</strong></p>
    <ul>
      <li><span class="label">Comment ils nous ont découvert :</span> {{ $data['decouverte']['objective'] }}</li>
      <li><span class="label">Demande particulière :</span>   
        {{ isset($data['decouverte']['specialRequest']) ? $data['decouverte']['specialRequest'] : 'Aucune demande particulière' }}
      </li>
    </ul>

    <p class="section-title"><strong>Commande :</strong></p>
    
    <!-- Boucle sur le cart pour afficher chaque borne, formule et options -->
    @foreach($data['cart'] as $item)
      <ul>
        <li><span class="label">Borne :</span> {{ $item['borne']['name'] }}</li>
        <li><span class="label">Formule sélectionnée :</span> {{ $item['formule']['name'] }} - {{ $item['formule']['price'] }}€</li>
        
        <!-- Vérification s'il y a des options -->
        <li><span class="label">Options :</span> 
          @if(count($item['options']) > 0)
            <ul>
              @foreach($item['options'] as $option)
                <li>{{ $option['name'] }} - {{ $option['price'] }}€ - {{ 'x'.$option['quantity'] }}</li>
              @endforeach
            </ul>
          @else
            Aucune option sélectionnée
          @endif
        </li>

        <!-- Vérification s'il y a des packs -->
        <li><span class="label">Packs :</span> 
          @if(count($item['packs']) > 0)
            <ul>
              @foreach($item['packs'] as $pack)
                <li>{{ $pack['name'] }} - {{ $pack['price'] }}€</li>
              @endforeach
            </ul>
          @else
            Aucun pack sélectionné
          @endif
        </li>
      </ul>
    @endforeach

    <p>Nous vous remercions pour votre demande. Notre équipe vous contactera prochainement pour en discuter plus en détail.</p>

    <div class="footer">
      <p>Cordialement,</p>
      <p>L'équipe {{ config('app.name') }}</p>
    </div>
  </div>
</body>
</html>
