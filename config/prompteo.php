<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Access rules (cahier des charges, decisions of 9 November 2026)
    |--------------------------------------------------------------------------
    */

    'trial' => [
        'days' => 3,
        'actions_per_day' => 20,
    ],

    'subscription' => [
        'actions_per_week' => 300,
        'reminder_days_before' => [7, 3],
    ],

    'choices' => [
        'free' => 2,
        'full' => 5,
        'full_visible' => 3,
    ],

    'plans' => [
        'mensuel' => ['label' => 'Mensuel', 'amount' => 2500, 'days' => 30],
        'trimestriel' => ['label' => 'Trimestriel', 'amount' => 6500, 'days' => 90],
    ],

    'currency' => 'XOF',

    /*
    |--------------------------------------------------------------------------
    | AI assistant (pre-fill of brackets). "none" works without any API key.
    |--------------------------------------------------------------------------
    */

    'ai' => [
        'driver' => env('PROMPTEO_AI_DRIVER', 'none'),
        'anthropic_key' => env('ANTHROPIC_API_KEY'),
        'anthropic_model' => env('PROMPTEO_AI_MODEL', 'claude-haiku-5-5'),
        'monthly_budget_fcfa' => (int) env('PROMPTEO_AI_MONTHLY_BUDGET', 0),
    ],

    /*
    |--------------------------------------------------------------------------
    | FedaPay (to check against the FedaPay documentation before going live)
    |--------------------------------------------------------------------------
    */

    'fedapay' => [
        'environment' => env('FEDAPAY_ENV', 'sandbox'),
        'secret_key' => env('FEDAPAY_SECRET_KEY'),
        'webhook_secret' => env('FEDAPAY_WEBHOOK_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Chariow : shared secret expected on the purchase webhook
    |--------------------------------------------------------------------------
    */

    'chariow' => [
        'webhook_secret' => env('CHARIOW_WEBHOOK_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Search : words the client types mapped to words used in the books
    |--------------------------------------------------------------------------
    */

    'synonyms' => [
        'shooting' => ['portrait', 'photo'],
        'photo' => ['portrait', 'shooting'],
        'photos' => ['portrait', 'shooting'],
        'linkedin' => ['corporate', 'professionnel'],
        'pro' => ['professionnel', 'corporate'],
        'pub' => ['publicite', 'ads'],
        'publicitaire' => ['publicite'],
        'facebook' => ['publicite', 'reseaux'],
        'instagram' => ['reseaux', 'post'],
        'tiktok' => ['video', 'reseaux'],
        'video' => ['clip', 'reel'],
        'site' => ['web', 'page'],
        'boutique' => ['ecommerce', 'shop'],
        'appli' => ['application'],
        'app' => ['application'],
        'article' => ['blog', 'seo'],
        'texte' => ['redaction', 'article'],
        'mail' => ['email'],
        'marque' => ['branding', 'identite'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Recommendations by prompt category
    |--------------------------------------------------------------------------
    | tools: names of tools from IA Secrètes (matched on ai_tools.nom).
    | shortcuts: commands from Tous les Codes Secrets de ChatGPT.
    */

    'recommendations' => [
        'Images - Shooting photo' => [
            'tool' => ['nom' => 'Gemini · Nano Banana', 'why' => 'Accepte une photo de référence et garde le visage fidèle. Alternative : ChatGPT Images.', 'source' => 'Le Prompt Parfait, ch. 10 et IA Secrètes'],
            'shortcuts' => ['/corporate', '/hdreal'],
        ],
        'Images - Logos' => [
            'tool' => ['nom' => 'Recraft V4', 'why' => 'Génère de vrais fichiers vectoriels (SVG) modifiables. Alternative : Ideogram 3 pour un logo typographique.', 'source' => 'IA Secrètes, chapitre 4'],
            'shortcuts' => ['/minimalist', '/4k'],
        ],
        'Images - Identité visuelle' => [
            'tool' => ['nom' => 'Recraft V4', 'why' => 'Garde une même palette et un même style sur tous les visuels.', 'source' => 'IA Secrètes, chapitre 2'],
            'shortcuts' => ['/minimalist', '/editorial'],
        ],
        'Images - Visuels marketing' => [
            'tool' => ['nom' => 'Ideogram 3', 'why' => 'Le plus précis pour un texte lisible dans l\'image.', 'source' => 'IA Secrètes, chapitre 2'],
            'shortcuts' => ['/producthero', '/metaaads'],
        ],
        'Images' => [
            'tool' => ['nom' => 'Nano Banana 2 (Google) & Seedream 4.5/5.0 (ByteDance)', 'why' => 'Alternatives sérieuses à Midjourney, avec un très bon rapport qualité-prix.', 'source' => 'IA Secrètes, chapitre 2'],
            'shortcuts' => ['/hdreal', '/cinematic'],
        ],
        'Vidéos' => [
            'tool' => ['nom' => 'Kling (Kuaishou)', 'why' => 'Très bonne qualité avec des crédits gratuits chaque jour. Alternative rapide : Hailuo.', 'source' => 'IA Secrètes, chapitre 3'],
            'shortcuts' => ['/cinematic'],
        ],
        'Texte et ChatGPT' => [
            'tool' => ['nom' => 'Kimi (Moonshot AI)', 'why' => 'Gratuit, très fort en rédaction longue et en analyse de documents. ChatGPT et Claude marchent aussi.', 'source' => 'IA Secrètes, chapitre 1'],
            'shortcuts' => ['/human', '/expert'],
        ],
        'Marketing digital' => [
            'tool' => ['nom' => 'Kimi (Moonshot AI)', 'why' => 'Gratuit et efficace pour les textes de vente. ChatGPT et Claude marchent aussi.', 'source' => 'IA Secrètes, chapitre 1'],
            'shortcuts' => ['/copywriter', '/viral'],
        ],
        'Business et études de cas' => [
            'tool' => ['nom' => 'DeepSeek', 'why' => 'Très bon en raisonnement et en stratégie, à petit prix.', 'source' => 'IA Secrètes, chapitre 1'],
            'shortcuts' => ['/strategy', '/ceo'],
        ],
        'Sites et applications' => [
            'tool' => ['nom' => 'Lovable', 'why' => 'Génère une application complète à partir d\'une simple description.', 'source' => 'IA Secrètes, chapitre 5'],
            'shortcuts' => ['/code', '/debug'],
        ],
        'Automatisation' => [
            'tool' => ['nom' => 'n8n', 'why' => 'Automatisations illimitées et gratuites en auto-hébergement.', 'source' => 'IA Secrètes, chapitre 6'],
            'shortcuts' => ['/strategy'],
        ],
        'default' => [
            'tool' => ['nom' => 'ChatGPT ou Claude', 'why' => 'Les deux outils de référence du Prompt Parfait pour ce type de demande.', 'source' => 'Le Prompt Parfait'],
            'shortcuts' => ['/expert'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default step-by-step advice by category (used when a prompt has none)
    |--------------------------------------------------------------------------
    */

    'advice' => [
        'Images - Shooting photo' => [
            'Choisis une photo nette, de face, sans lunettes de soleil.',
            'Ouvre l\'outil conseillé, joins la photo puis colle le prompt.',
            'Vérifie le visage et les accessoires. Si un détail manque, répète-le dans le prompt.',
            'Compte 2 à 3 essais avant le résultat final : c\'est normal.',
        ],
        'Images' => [
            'Colle le prompt dans l\'outil conseillé.',
            'Si tu as un produit ou un logo, joins sa photo pour qu\'il soit respecté.',
            'Génère 3 à 4 variantes et garde la meilleure.',
            'Ajuste un seul détail à la fois dans le prompt pour affiner.',
        ],
        'Vidéos' => [
            'Prépare d\'abord l\'image de départ si le prompt en demande une.',
            'Colle le prompt dans l\'outil vidéo conseillé.',
            'Commence par une durée courte pour tester, puis allonge.',
            'Garde la même description du sujet d\'une scène à l\'autre.',
        ],
        'Sites et applications' => [
            'Colle le prompt tel quel dans l\'outil conseillé.',
            'Laisse l\'outil générer une première version complète.',
            'Corrige une seule chose à la fois, en décrivant le résultat attendu.',
            'Teste sur téléphone avant de publier.',
        ],
        'default' => [
            'Colle le prompt dans l\'outil conseillé.',
            'Lis la première réponse et demande une version plus courte ou plus précise si besoin.',
            'Ajoute un exemple de ce que tu aimes pour guider le style.',
            'Garde le prompt qui marche dans tes favoris.',
        ],
    ],
];
