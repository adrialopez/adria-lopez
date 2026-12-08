<?php
/**
 * Adrià López Theme — ACF Local Field Groups
 * Compatible with ACF FREE (no repeaters).
 * Uses individual fields for all content.
 */

$pro_location = [
    [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ],
    [ [ 'param' => 'page_slug', 'operator' => '==', 'value' => 'adria-lopez' ] ],
];

// ─────────────────────────────────────────────────────────────
// GROUP 1 — PRO Page: Hero & About images
// ─────────────────────────────────────────────────────────────
acf_add_local_field_group( [
    'key'        => 'group_al_images',
    'title'      => '📸 Imágenes — Hero y About',
    'menu_order' => 0,
    'fields'     => [
        [
            'key'           => 'field_hero_image',
            'label'         => 'Hero — foto derecha',
            'name'          => 'hero_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'instructions'  => 'Foto vertical/portrait. Mínimo 800px de ancho.',
        ],
        [
            'key'           => 'field_about_image',
            'label'         => 'About — tu foto',
            'name'          => 'about_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
            'instructions'  => 'Foto cuadrada o portrait.',
        ],
    ],
    'location' => $pro_location,
    'active'   => true,
] );

// ─────────────────────────────────────────────────────────────
// GROUP 2 — Speaking: 5 photos + 2 YouTube
// ─────────────────────────────────────────────────────────────
acf_add_local_field_group( [
    'key'        => 'group_al_speaking',
    'title'      => '🎤 Speaking — Fotos y vídeos',
    'menu_order' => 1,
    'fields'     => [
        // Photo 1 — large main
        [
            'key'           => 'field_sp1',
            'label'         => 'Foto 1 — GRANDE (ocupa toda la altura)',
            'name'          => 'speaking_photo_1',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'instructions'  => 'Esta foto ocupa la columna izquierda entera. Sube: ce6a31fd.jpg',
        ],
        [
            'key'   => 'field_sp1_alt',
            'label' => 'Foto 1 — Alt text',
            'name'  => 'speaking_photo_1_alt',
            'type'  => 'text',
        ],
        // Photo 2
        [
            'key'           => 'field_sp2',
            'label'         => 'Foto 2',
            'name'          => 'speaking_photo_2',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
        ],
        [
            'key'   => 'field_sp2_alt',
            'label' => 'Foto 2 — Alt text',
            'name'  => 'speaking_photo_2_alt',
            'type'  => 'text',
        ],
        // Photo 3
        [
            'key'           => 'field_sp3',
            'label'         => 'Foto 3',
            'name'          => 'speaking_photo_3',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
        ],
        [
            'key'   => 'field_sp3_alt',
            'label' => 'Foto 3 — Alt text',
            'name'  => 'speaking_photo_3_alt',
            'type'  => 'text',
        ],
        // Photo 4
        [
            'key'           => 'field_sp4',
            'label'         => 'Foto 4',
            'name'          => 'speaking_photo_4',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
        ],
        [
            'key'   => 'field_sp4_alt',
            'label' => 'Foto 4 — Alt text',
            'name'  => 'speaking_photo_4_alt',
            'type'  => 'text',
        ],
        // Photo 5
        [
            'key'           => 'field_sp5',
            'label'         => 'Foto 5',
            'name'          => 'speaking_photo_5',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
        ],
        [
            'key'   => 'field_sp5_alt',
            'label' => 'Foto 5 — Alt text',
            'name'  => 'speaking_photo_5_alt',
            'type'  => 'text',
        ],
        // YouTube 1
        [
            'key'          => 'field_yt1_id',
            'label'        => 'YouTube 1 — ID del vídeo',
            'name'         => 'youtube_1_id',
            'type'         => 'text',
            'instructions' => 'Solo el ID, ej: y9lpdtZ4q8g (de youtube.com/watch?v=XXX)',
            'default_value'=> 'y9lpdtZ4q8g',
        ],
        [
            'key'          => 'field_yt1_title',
            'label'        => 'YouTube 1 — Título',
            'name'         => 'youtube_1_title',
            'type'         => 'text',
            'default_value'=> 'Adrià López de Cupra — Think Digital Summit 2025',
        ],
        // YouTube 2
        [
            'key'          => 'field_yt2_id',
            'label'        => 'YouTube 2 — ID del vídeo',
            'name'         => 'youtube_2_id',
            'type'         => 'text',
            'default_value'=> 'vfdYca1hkRM',
        ],
        [
            'key'          => 'field_yt2_title',
            'label'        => 'YouTube 2 — Título',
            'name'         => 'youtube_2_title',
            'type'         => 'text',
            'default_value'=> 'How SEAT designed a pioneering 360º privacy strategy',
        ],
    ],
    'location' => $pro_location,
    'active'   => true,
] );

// ─────────────────────────────────────────────────────────────
// GROUP 3 — Teaching: logos de universidades
// ─────────────────────────────────────────────────────────────
acf_add_local_field_group( [
    'key'        => 'group_al_teaching',
    'title'      => '🎓 Teaching — Logos universidades',
    'menu_order' => 2,
    'fields'     => [
        [
            'key'           => 'field_nuclio_logo',
            'label'         => 'Nuclio — Logo',
            'name'          => 'nuclio_logo',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
            'instructions'  => 'Sube: nuclio.webp (se aplicará filtro blanco automáticamente)',
        ],
        [
            'key'           => 'field_il3_logo',
            'label'         => 'IL3 — Logo',
            'name'          => 'il3_logo',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
            'instructions'  => 'Sube: il3.svg',
        ],
    ],
    'location' => $pro_location,
    'active'   => true,
] );

// ─────────────────────────────────────────────────────────────
// GROUP 4 — DJ Page: imágenes
// ─────────────────────────────────────────────────────────────
acf_add_local_field_group( [
    'key'        => 'group_al_dj',
    'title'      => '🎧 DJ Page — Imágenes',
    'menu_order' => 0,
    'fields'     => [
        [
            'key'           => 'field_dj_hero_image',
            'label'         => 'Hero / Avatar (foto circular)',
            'name'          => 'dj_hero_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
            'instructions'  => 'Sube: d000c234.jpg',
        ],
        [
            'key'           => 'field_dj_bio_image',
            'label'         => 'Bio — foto lateral',
            'name'          => 'dj_bio_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
            'instructions'  => 'Sube: ae61fb7d.jpg',
        ],
    ],
    'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'page-dj.php' ] ] ],
    'active'   => true,
] );
