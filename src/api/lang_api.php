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

        'shortcuts_title' => 'Raccourcis clavier Markdown',
        'shortcuts_desc' => 'Utilisez ces raccourcis lors de la rédaction de vos tickets pour gagner du temps.',
        'action' => 'Action',
        'bold' => 'Mettre en gras',
        'italic' => 'Mettre en italique',
        'link' => 'Insérer un lien',
        'image' => 'Insérer une image',
        'blockquote' => 'Citation (Blockquote)',
        'code_block' => 'Bloc de code',
        'bullet_list' => 'Liste à puces',
        'numbered_list' => 'Liste numérotée',
        'toggle_preview' => 'Activer/Désactiver l\'aperçu',

        'menu_account' => 'Mon compte',
        'menu_shortcuts' => 'Raccourcis clavier',
        'menu_language' => 'Langue',
        'menu_stats' => 'Statistiques',

        'lang_french' => 'Français',
        'lang_english' => 'Anglais',
        'lang_spanish' => 'Espagnol',

        'my_tickets' => 'Mes tickets',
        'btn_new' => 'Nouveau',
        'filter_priority' => 'Priorité',
        'filter_status' => 'Statut',
        'filter_category' => 'Catégorie',
        'all_f' => 'Toutes',
        'all_m' => 'Tous',

        'prio_low' => 'Basse',
        'prio_medium' => 'Moyenne',
        'prio_high' => 'Haute',
        'status_open' => 'Ouvert',
        'status_inprogress' => 'En cours',
        'status_resolved' => 'Résolu',

        'profile_display_name' => 'Nom d\'affichage',
        'profile_avatar' => 'Avatar',
        'profile_banner_color' => 'Couleur de bannière',
        'profile_save_btn' => 'Enregistrer les modifications',

        'ticket_create_title' => 'Créer un nouveau ticket',
        'ticket_title_label' => 'Titre du ticket',
        'ticket_category' => 'Catégorie',
        'ticket_priority' => 'Priorité',
        'ticket_visibility' => 'Visibilité',
        'ticket_vis_public' => 'Public (Visible par tous)',
        'ticket_assign_tutor' => 'Assigner à un tuteur (Optionnel)',
        'ticket_tutor_placeholder' => 'Tapez le nom d\'un tuteur...',
        'ticket_description' => 'Description',
        'ticket_desc_placeholder' => 'Décrivez votre problème ici...',
        'ticket_cancel' => 'Annuler',
        'ticket_submit' => 'Envoyer le ticket',

        'forum_public_title' => 'Forum Public',
        'forum_subject' => 'Sujet',

        'user_settings' => 'Paramètres utilisateur',
    ],
    'en' => [
        'settings' => 'User Settings',
        'my_account' => 'My Account',
        'language' => 'Language',
        'select_language' => 'Select a language',
        'save' => 'Save',
        'logout' => 'Log out',
        'langF' => 'French',


        'shortcuts_title' => 'Markdown Keyboard Shortcuts',
        'shortcuts_desc' => 'Use these shortcuts when writing your tickets to save time.',
        'action' => 'Action',
        'bold' => 'Bold',
        'italic' => 'Italic',
        'link' => 'Insert a link',
        'image' => 'Insert an image',
        'blockquote' => 'Blockquote',
        'code_block' => 'Code block',
        'bullet_list' => 'Bullet list',
        'numbered_list' => 'Numbered list',
        'toggle_preview' => 'Toggle preview',

        'menu_account' => 'My account',
        'menu_shortcuts' => 'Keyboard shortcuts',
        'menu_language' => 'Language',
        'menu_stats' => 'Statistics',

        'lang_french' => 'French',
        'lang_english' => 'English',
        'lang_spanish' => 'Spanish',

        'my_tickets' => 'My tickets',
        'btn_new' => 'New',
        'filter_priority' => 'Priority',
        'filter_status' => 'Status',
        'filter_category' => 'Category',
        'all_f' => 'All',
        'all_m' => 'All',

        'prio_low' => 'Low',
        'prio_medium' => 'Medium',
        'prio_high' => 'High',
        'status_open' => 'Open',
        'status_inprogress' => 'In progress',
        'status_resolved' => 'Resolved',

        'profile_display_name' => 'Display name',
        'profile_avatar' => 'Avatar',
        'profile_banner_color' => 'Banner color',
        'profile_save_btn' => 'Save changes',

        'ticket_create_title' => 'Create a new ticket',
        'ticket_title_label' => 'Ticket title',
        'ticket_category' => 'Category',
        'ticket_priority' => 'Priority',
        'ticket_visibility' => 'Visibility',
        'ticket_vis_public' => 'Public (Visible to everyone)',
        'ticket_assign_tutor' => 'Assign to a tutor (Optional)',
        'ticket_tutor_placeholder' => 'Type a tutor\'s name...',
        'ticket_description' => 'Description',
        'ticket_desc_placeholder' => 'Describe your problem here...',
        'ticket_cancel' => 'Cancel',
        'ticket_submit' => 'Submit ticket',

        'forum_public_title' => 'Public Forum',
        'forum_subject' => 'Subject',

        'user_settings' => 'User settings',

    ],
    'es' => [
        'settings' => 'Configuración de usuario',
        'my_account' => 'Mi cuenta',
        'language' => 'Idioma',
        'select_language' => 'Selecciona un idioma',
        'save' => 'Guardar',
        'logout' => 'Cerrar sesión',
        'langF' => 'Francesse',

        'shortcuts_title' => 'Atajos de teclado Markdown',
        'shortcuts_desc' => 'Usa estos atajos al redactar tus tickets para ahorrar tiempo.',
        'action' => 'Acción',
        'bold' => 'Poner en negrita',
        'italic' => 'Poner en cursiva',
        'link' => 'Insertar un enlace',
        'image' => 'Insertar una imagen',
        'blockquote' => 'Cita (Blockquote)',
        'code_block' => 'Bloque de código',
        'bullet_list' => 'Lista con viñetas',
        'numbered_list' => 'Lista numerada',
        'toggle_preview' => 'Activar/Desactivar vista previa',

        'menu_account' => 'Mi cuenta',
        'menu_shortcuts' => 'Atajos de teclado',
        'menu_language' => 'Idioma',
        'menu_stats' => 'Estadísticas',

        'lang_french' => 'Francés',
        'lang_english' => 'Inglés',
        'lang_spanish' => 'Español',

        'my_tickets' => 'Mis tickets',
        'btn_new' => 'Nuevo',
        'filter_priority' => 'Prioridad',
        'filter_status' => 'Estado',
        'filter_category' => 'Categoría',
        'all_f' => 'Todas',
        'all_m' => 'Todos',

        'prio_low' => 'Baja',
        'prio_medium' => 'Media',
        'prio_high' => 'Alta',
        'status_open' => 'Abierto',
        'status_inprogress' => 'En curso',
        'status_resolved' => 'Resuelto',

        'profile_display_name' => 'Nombre para mostrar',
        'profile_avatar' => 'Avatar',
        'profile_banner_color' => 'Color del banner',
        'profile_save_btn' => 'Guardar cambios',

        'ticket_create_title' => 'Crear un nuevo ticket',
        'ticket_title_label' => 'Título del ticket',
        'ticket_category' => 'Categoría',
        'ticket_priority' => 'Prioridad',
        'ticket_visibility' => 'Visibilidad',
        'ticket_vis_public' => 'Público (Visible para todos)',
        'ticket_assign_tutor' => 'Asignar a un tutor (Opcional)',
        'ticket_tutor_placeholder' => 'Escribe el nombre de un tutor...',
        'ticket_description' => 'Descripción',
        'ticket_desc_placeholder' => 'Describe tu problema aquí...',
        'ticket_cancel' => 'Cancelar',
        'ticket_submit' => 'Enviar ticket',

        'forum_public_title' => 'Foro Público',
        'forum_subject' => 'Asunto',

        'user_settings' => 'Configuración de usuario',

    ]
];

$userLang = $_SESSION['user_lang'] ?? 'fr';

if (!array_key_exists($userLang, $translations)) {
    $userLang = 'fr';
}

$lang = $translations[$userLang];
