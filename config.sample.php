<?php
// Copia este archivo como config.php FUERA de la carpeta pública, en una de estas rutas:
//   - una carpeta hermana:  ../migrana_private/config.php   (recomendado)
//   - o ../private/config.php
// (Si no es posible, puede ir en la raíz del sitio como config.php: .htaccess lo protege.)
// Usa los mismos datos de IA que SMASP Call (Ajustes → Asistente de IA).
return [
    'ai_url'   => 'https://api.mistral.ai/v1',   // dirección base de la API compatible con OpenAI (sin /chat/completions)
    'ai_key'   => 'PEGA-AQUI-LA-CLAVE',
    'ai_model' => 'mistral-small-latest',

    'ai_max_tokens' => 700,     // longitud máxima de cada respuesta
    'ai_timeout'    => 55,      // segundos (Hostinger corta las peticiones a los ~60 s)

    'limite_hora'       => 15,  // preguntas por persona y hora
    'limite_dia'        => 40,  // preguntas por persona y día
    'limite_global_dia' => 400, // preguntas totales al día (control de gasto)

    'datos_dir' => '',          // carpeta para los contadores de uso (vacío = ./datos junto a este archivo)
    'web_smasp' => 'https://smasp.org',
    'contacto'  => '',          // correo para sugerencias (opcional; se muestra en el pie)
];
