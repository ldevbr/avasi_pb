<?php

return [
    'navigation' => 'Menus',
    'subheading' => 'Menus belong to the site: change them here and every navigation and footer block using the menu updates.',
    'items_heading' => 'Items · :menu',
    'defaults' => [
        'main' => 'Main menu',
        'footer' => 'Footer',
    ],
    'fields' => [
        'name' => 'Name',
        'items' => 'Items',
        'children' => 'Sub-items',
        'label' => 'Label',
        'link_type' => 'Link type',
        'page' => 'Page',
        'anchor' => 'Anchor',
        'url' => 'URL',
        'style' => 'Style',
    ],
    'helpers' => [
        'anchor' => 'Name set in "Anchor" in the block Appearance.',
    ],
    'link_types' => [
        'page' => 'Site page',
        'anchor' => 'Anchor',
        'url' => 'External URL',
        'none' => 'No link (groups sub-items)',
    ],
    'styles' => [
        'link' => 'Link',
        'button' => 'Highlighted button',
    ],
    'empty' => [
        'heading' => 'No menus yet',
        'description' => 'Create a menu and pick it in navigation and footer blocks.',
    ],
    'actions' => [
        'create' => 'New menu',
        'edit_items' => 'Edit items',
        'save_items' => 'Save items',
        'add_item' => 'Add item',
        'add_child' => 'Add sub-item',
        'rename' => 'Rename',
        'duplicate' => 'Duplicate menu',
        'delete' => 'Delete menu',
        'delete_heading' => 'Delete menu',
        'delete_description' => 'Blocks using this menu will show no links. This cannot be undone.',
    ],
    'notifications' => [
        'created' => 'Menu created.',
        'saved' => 'Items saved.',
        'duplicated' => 'Menu duplicated.',
        'deleted' => 'Menu deleted.',
    ],
    'validation' => [
        'name' => 'Enter a name of up to 60 characters.',
        'label' => 'Every item needs a label of up to 60 characters.',
        'link' => 'Invalid link destination.',
        'anchor' => 'Use lowercase letters, numbers and hyphens in the anchor.',
        'depth' => 'Sub-items cannot have sub-items.',
    ],
];
