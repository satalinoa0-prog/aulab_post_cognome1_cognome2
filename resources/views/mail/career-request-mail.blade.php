<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Richiesta di lavoro</title>
</head>
<body>
    <h1>Nuova richiesta di lavoro ricevuta</h1>

    <p>Hai ricevuto una nuova richiesta per diventare parte del team di The Aulab Post.</p>

    <p><strong>Nome:</strong> {{ $info['user']->name }}</p>
    <p><strong>Email:</strong> {{ $info['email'] }}</p>
    <p><strong>Ruolo richiesto:</strong> {{ $info['role'] }}</p>
    <p><strong>Messaggio di presentazione:</strong></p>
    <p>{{ $info['message'] }}</p>
</body>
</html>