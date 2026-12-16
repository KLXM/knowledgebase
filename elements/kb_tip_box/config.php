<?php

declare(strict_types=1);

use FriendsOfREDAXO\Builder\Helper;

$_ci = Helper::elementTranslator('kb_tip_box');

return [
    'label' => $_ci('label', 'KB Tipp-Kasten'),
    'icon' => 'fa fa-lightbulb-o',
    'description' => $_ci('description', 'Hervorgehobener Kasten mit nummerierten Tipps, z. B. „Tipps aus der Praxis“. Symbol und Nummern kommen aus der Gestaltung – bitte keine Emojis eintragen.'),
    'category' => '00 :: Knowledgebase',
    'version' => '1.0.0',
    'field_groups' => [
        'content' => [
            'label' => $_ci('group_content', 'Inhalt'),
            'icon' => 'fa-lightbulb-o',
            'fields' => ['label', 'title', 'heading_level', 'intro', 'items', 'outro'],
        ],
    ],
    'fields' => [
        'label' => [
            'type' => 'text',
            'label' => $_ci('field_label', 'Hinweiszeile'),
            'default' => 'Tipps aus der Praxis',
            'notice' => $_ci('field_label_notice', 'Kleine Zeile über der Überschrift. Leer lassen, wenn nicht gewünscht.'),
        ],
        'title' => [
            'type' => 'text',
            'label' => $_ci('field_title', 'Überschrift'),
        ],
        'heading_level' => [
            'type' => 'choice',
            'label' => $_ci('field_heading_level', 'Ebene der Überschrift'),
            'choices' => [
                'h3' => 'H3 (Unterabschnitt)',
                'h2' => 'H2 (Abschnitt)',
                'h4' => 'H4',
            ],
            'default' => 'h3',
        ],
        'intro' => [
            'type' => 'textarea',
            'label' => $_ci('field_intro', 'Einleitung (optional)'),
        ],
        'items' => [
            'type' => 'repeater',
            'label' => $_ci('field_items', 'Tipps'),
            'min' => 1,
            'add_label' => $_ci('field_items_add', 'Tipp hinzufügen'),
            'fields' => [
                'title' => [
                    'type' => 'text',
                    'label' => $_ci('field_item_title', 'Titel des Tipps'),
                    'notice' => $_ci('field_item_title_notice', 'Ohne „Tipp 1:“ – die Nummer setzt der Kasten selbst.'),
                ],
                'text' => [
                    'type' => 'tinymce',
                    'profile' => 'default',
                    'label' => $_ci('field_item_text', 'Text'),
                ],
            ],
        ],
        'outro' => [
            'type' => 'tinymce',
            'profile' => 'default',
            'label' => $_ci('field_outro', 'Abschluss (optional)'),
        ],
    ],
];
