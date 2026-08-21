<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau message de contact</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #0A5EA8; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
        .field { margin-bottom: 15px; }
        .field-label { font-weight: bold; color: #0A5EA8; }
        .field-value { margin-top: 5px; padding: 10px; background: white; border-radius: 4px; border-left: 3px solid #0A5EA8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Nouveau message de contact</h1>
            <p>Reçu via le formulaire du site</p>
        </div>
        <div class="content">
            <div class="field">
                <div class="field-label">Nom</div>
                <div class="field-value">{{ $name }}</div>
            </div>
            <div class="field">
                <div class="field-label">Email</div>
                <div class="field-value">{{ $email }}</div>
            </div>
            <div class="field">
                <div class="field-label">Téléphone</div>
                <div class="field-value">{{ $phone }}</div>
            </div>
            <div class="field">
                <div class="field-label">Objet</div>
                <div class="field-value">{{ $subjectLine }}</div>
            </div>
            <div class="field">
                <div class="field-label">Message</div>
                <div class="field-value">{!! nl2br(e($messageContent)) !!}</div>
            </div>
        </div>
    </div>
</body>
</html>
