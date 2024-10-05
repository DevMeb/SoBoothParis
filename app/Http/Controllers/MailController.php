<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RecapitulatifEmail;

class MailController extends Controller
{
    public function sendMail(Request $request)
    {
        $data = $request->all();
        
        // Envoi de l'email avec les données du formulaire
        Mail::to('mehdi-mebarki@live.fr')->send(new RecapitulatifEmail($data));

        return response()->json(['message' => 'Email envoyé avec succès']);
    }
}
