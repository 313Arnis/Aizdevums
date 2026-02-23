<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            padding: 20px;
            border: 1px solid #eeeeee;
            border-radius: 4px;
            max-width: 600px;
            background-color: #ffffff;
        }
        .header {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }
        .info {
            margin: 20px 0;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 3px solid #4f46e5;
        }
        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <p class="header">
            Sveiks, {{ str_ends_with(trim($aizdevums->draugs), 's') ? mb_substr(trim($aizdevums->draugs), 0, -1) : $aizdevums->draugs }}! 👋
        </p>
        
        <p>Atgādinājums par lietu, ko no manis aizņēmies.</p>
        
        <div class="info">
            <strong>Manta:</strong> {{ $aizdevums->prieksmets }}<br>
            <strong>Aizņemšanās datums:</strong> {{ $aizdevums->created_at->format('d.m.Y') }}<br>
            <strong>Atdošanas datums:</strong> <span style="color: #e11d48; font-weight: bold;">{{ $aizdevums->atgriezsanas_datums->format('d.m.Y') }}</span>
        </div>
        
        <p>Būtu forši, ja mēs tuvākajā laikā varētu sarunāt, kad tu to varētu atdot. Dod ziņu!</p>
        
        <p class="footer">
            Paldies,<br>
            Arnis
        </p>
    </div>
</body>
</html>