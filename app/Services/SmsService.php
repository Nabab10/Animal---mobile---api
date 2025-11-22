<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;
use Twilio\Exceptions\TwilioException;

class SmsService
{
    protected $twilioClient;
    protected $fromNumber;

    public function __construct()
    {
        $accountSid = config('services.twilio.account_sid');
        $authToken = config('services.twilio.auth_token');
        $this->fromNumber = config('services.twilio.from_number');

        if ($accountSid && $authToken) {
            $this->twilioClient = new Client($accountSid, $authToken);
        }
    }

    /**
     * Envoyer un SMS avec un code de vérification
     *
     * @param string $to Numéro de téléphone (format: +225XXXXXXXXX)
     * @param string $code Code de vérification à envoyer
     * @param string $userName Nom de l'utilisateur (optionnel)
     * @return bool
     */
    public function sendVerificationCode(string $to, string $code, string $userName = ''): bool
    {
        try {
            // Formater le numéro de téléphone (ajouter l'indicatif si nécessaire)
            $formattedNumber = $this->formatPhoneNumber($to);

            // Message SMS
            $message = "Bonjour" . ($userName ? " {$userName}" : '') . ",\n\n";
            $message .= "Votre code de vérification Bovin est : {$code}\n\n";
            $message .= "Ce code est valide pendant 5 minutes. Ne partagez jamais ce code avec quelqu'un.";

            // Vérifier si Twilio est configuré
            if (!$this->twilioClient || !$this->fromNumber) {
                // Mode développement : logger le SMS au lieu de l'envoyer
                Log::info('SMS (Mode Dev - Non envoyé)', [
                    'to' => $formattedNumber,
                    'code' => $code,
                    'message' => $message
                ]);
                return true; // Retourner true pour simuler l'envoi réussi
            }

            // Envoyer le SMS via Twilio
            $this->twilioClient->messages->create(
                $formattedNumber,
                [
                    'from' => $this->fromNumber,
                    'body' => $message
                ]
            );

            Log::info('SMS envoyé avec succès', [
                'to' => $formattedNumber,
                'code' => $code
            ]);

            return true;
        } catch (TwilioException $e) {
            Log::error('Erreur Twilio lors de l\'envoi du SMS : ' . $e->getMessage(), [
                'to' => $to,
                'error' => $e->getCode()
            ]);
            return false;
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'envoi du SMS : ' . $e->getMessage(), [
                'to' => $to
            ]);
            return false;
        }
    }

    /**
     * Formater le numéro de téléphone pour Twilio
     * Format attendu : +225XXXXXXXXX (avec indicatif pays)
     *
     * @param string $phoneNumber
     * @return string
     */
    protected function formatPhoneNumber(string $phoneNumber): string
    {
        // Nettoyer le numéro (garder uniquement les chiffres)
        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);

       
        if (strlen($cleaned) === 10 && strpos($cleaned, '0') === 0) {
            $cleaned = '+225' . substr($cleaned, 1);
        } elseif (strpos($cleaned, '+') !== 0 && strpos($cleaned, '225') !== 0) {
            $cleaned = '+225' . $cleaned;
        } elseif (strpos($cleaned, '225') === 0 && strpos($cleaned, '+') !== 0) {
            // Si indicatif sans +
            $cleaned = '+' . $cleaned;
        }

        return $cleaned;
    }

    /**
     * Masquer un numéro de téléphone pour l'affichage
     * Exemple: +2250123456789 -> +225******789
     *
     * @param string $phoneNumber
     * @return string
     */
    public function maskPhoneNumber(string $phoneNumber): string
    {
        $cleaned = preg_replace('/[^0-9+]/', '', $phoneNumber);
        
        if (strlen($cleaned) <= 6) {
            return $cleaned;
        }

        // Garder les 3 premiers et les 3 derniers caractères
        $start = substr($cleaned, 0, 3);
        $end = substr($cleaned, -3);
        $middle = str_repeat('*', max(3, strlen($cleaned) - 6));

        return $start . $middle . $end;
    }
}

