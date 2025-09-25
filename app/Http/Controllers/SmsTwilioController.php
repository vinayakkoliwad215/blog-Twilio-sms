<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;

class SmsTwilioController extends Controller
{
    //
    public function sendSms()
    {
        $receiverNumber = '+917996971380';
        $message = 'Hi Vinayak Koliwad 
        this is Your twilio For 
        Testing Purpose Check this
        -Vinayak Koliwad
        Thank You';
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $fromNumber = env('TWILIO_FROM');
  
        try {
            $client = new Client($sid, $token);
            $client->messages->create($receiverNumber, [
                'from' => $fromNumber, 
                'body' => $message
            ]);

            return 'SMS Sent Successfully.';
        } catch (Exception $e) {
            return 'Error: ' . $e->getMessage();
        }
    }
}
