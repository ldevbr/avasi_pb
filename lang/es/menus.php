<?php

return [
    'navigation' => 'Menús',
    'subheading' => 'Los menús son del sitio: cámbialos aquí y todos los bloques de navegación y pie que los usan se actualizan.',
    'items_heading' => 'Elementos · :menu',
    'defaults' => [
        'main' => 'Menú principal',
        'footer' => 'Pie de página',
    ],
    'fields' => [
        'name' => 'Nombre',
        'items' => 'Elementos',
        'children' => 'Subelementos',
        'label' => 'Etiqueta',
        'link_type' => 'Tipo de enlace',
        'page' => 'Página',
        'anchor' => 'Ancla',
        'url' => 'URL',
        'style' => 'Estilo',
    ],
    'helpers' => [
        'anchor' => 'Nombre definido en "Ancla" en la Apariencia del bloque.',
    ],
    'link_types' => [
        'page' => 'Página del sitio',
        'anchor' => 'Ancla',
        'url' => 'URL externa',
        'none' => 'Sin enlace (agrupa subelementos)',
    ],
    'styles' => [
        'link' => 'Enlace',
        'button' => 'Botón destacado',
    ],
    'empty' => [
        'heading' => 'Aún no hay menús',
        'description' => 'Crea un menú y elígelo en los bloques de navegación y pie.',
    ],
    'actions' => [
        'create' => 'Nuevo menú',
        'edit_items' => 'Editar elementos',
        'save_items' => 'Guardar elementos',
        'add_item' => 'Agregar elemento',
        'add_child' => 'Agregar subelemento',
        'rename' => 'Renombrar',
        'duplicate' => 'Duplicar menú',
        'delete' => 'Eliminar menú',
        'delete_heading' => 'Eliminar menú',
        'delete_description' => 'Los bloques que usan este menú quedarán sin enlaces. Esta acción no se puede deshacer.',
    ],
    'notifications' => [
        'created' => 'Menú creado.',
        'saved' => 'Elementos guardados.',
        'duplicated' => 'Menú duplicado.',
        'deleted' => 'Menú eliminado.',
    ],
    'validation' => [
        'name' => 'Ingresa un nombre de hasta 60 caracteres.',
        'label' => 'Cada elemento necesita una etiqueta de hasta 60 caracteres.',
        'link' => 'Destino del enlace no válido.',
        'anchor' => 'Usa minúsculas, números y guiones en el ancla.',
        'depth' => 'Los subelementos no pueden tener subelementos.',
    ],
];
