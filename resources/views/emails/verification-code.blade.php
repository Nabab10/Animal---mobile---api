<x-mail::message>
# Code de vérification

Bonjour{{ $userName ? ' ' . $userName : '' }},

Vous avez demandé à vous connecter à votre compte Bovin. Utilisez le code suivant pour compléter votre connexion :

<x-mail::panel>
## {{ $code }}
</x-mail::panel>

Ce code est valide pendant **5 minutes**. Ne partagez jamais ce code avec quelqu'un.

Si vous n'avez pas demandé ce code, veuillez ignorer cet email.

Merci,<br>
L'équipe technique
</x-mail::message>

