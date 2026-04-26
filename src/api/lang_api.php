<?php

require_once __DIR__ . '/../config/db.php';

$translations = [
    'fr' => [
        'settings' => 'Paramètres utilisateur',
        'my_account' => 'Mon compte',
        'language' => 'Langue',
        'select_language' => 'Sélectionne une langue',
        'save' => 'Enregistrer',
        'logout' => 'Déconnecter',
        'langF' => 'Français'
    ],
    'en' => [
        'settings' => 'User Settings',
        'my_account' => 'My Account',
        'language' => 'Language',
        'select_language' => 'Select a language',
        'save' => 'Save',
        'logout' => 'Log out',
        'langF' => 'French'
    ],
    'es' => [
        'settings' => 'Configuración de usuario',
        'my_account' => 'Mi cuenta',
        'language' => 'Idioma',
        'select_language' => 'Selecciona un idioma',
        'save' => 'Guardar',
        'logout' => 'Cerrar sesión',
        'langF' => 'Francesse'
    ]
];

$userLang = $_SESSION['user_lang'] ?? 'fr';

if (!array_key_exists($userLang, $translations)) {
    $userLang = 'fr';
}

$lang = $translations[$userLang];
