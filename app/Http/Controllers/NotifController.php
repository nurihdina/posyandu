<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class NotifController extends Controller
{
    public function saveToken(Request $request)
    {
        DB::table('tokens')->insert([
            'token' => $request->token,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json(['success' => true]);
    }

    public function kirimNotif()
    {
        $tokens = DB::table('tokens')->pluck('token');

        $accessToken = $this->getAccessToken();

        foreach ($tokens as $token) {

            $data = [
                "message" => [
                    "token" => $token,
                    "notification" => [
                        "title" => "Posyandu",
                        "body" => "Jadwal imunisasi hari ini!"
                    ],
                    "webpush" => [
                        "notification" => [
                            "title" => "Posyandu",
                            "body" => "Jadwal imunisasi hari ini!"
                        ]
                    ]
                ]
            ];

            Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post(
                'https://fcm.googleapis.com/v1/projects/posyandu-notif/messages:send',
                $data
            );
        }

        return "Notifikasi dikirim!";
    }

    private function getAccessToken()
    {
        $keyFile = json_decode(file_get_contents(base_path('firebase_credentials.json')), true);

        $now = time();
        $payload = [
            "iss" => $keyFile['client_email'],
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud" => $keyFile['token_uri'],
            "iat" => $now,
            "exp" => $now + 3600
        ];

        $jwt = $this->createJWT($payload, $keyFile['private_key']);

        $response = Http::asForm()->post($keyFile['token_uri'], [
            "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
            "assertion" => $jwt
        ]);

        return $response['access_token'];
    }

    private function createJWT($payload, $privateKey)
    {
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];

        $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
        $base64UrlPayload = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');

        openssl_sign($base64UrlHeader . "." . $base64UrlPayload, $signature, $privateKey, 'SHA256');

        $base64UrlSignature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }
}