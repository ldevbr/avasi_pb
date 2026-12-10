<?php

return [
    'navigation' => 'Menus',
    'subheading' => 'Menus são do site: altere aqui e todos os blocos de navegação e rodapé que usam o menu se atualizam.',
    'items_heading' => 'Itens · :menu',
    'defaults' => [
        'main' => 'Menu principal',
        'footer' => 'Rodapé',
    ],
    'fields' => [
        'name' => 'Nome',
        'items' => 'Itens',
        'children' => 'Subitens',
        'label' => 'Rótulo',
        'link_type' => 'Tipo de link',
        'page' => 'Página',
        'anchor' => 'Âncora',
        'url' => 'URL',
        'style' => 'Estilo',
    ],
    'helpers' => [
        'anchor' => 'Nome definido em "Âncora" na Aparência do bloco.',
    ],
    'link_types' => [
        'page' => 'Página do site',
        'anchor' => 'Âncora',
        'url' => 'URL externa',
        'none' => 'Sem link (agrupa subitens)',
    ],
    'styles' => [
        'link' => 'Link',
        'button' => 'Botão em destaque',
    ],
    'empty' => [
        'heading' => 'Nenhum menu ainda',
        'description' => 'Crie um menu e escolha-o nos blocos de navegação e rodapé.',
    ],
    'actions' => [
        'create' => 'Novo menu',
        'edit_items' => 'Editar itens',
        'save_items' => 'Salvar itens',
        'add_item' => 'Adicionar item',
        'add_child' => 'Adicionar subitem',
        'rename' => 'Renomear',
        'duplicate' => 'Duplicar menu',
        'delete' => 'Excluir menu',
        'delete_heading' => 'Excluir menu',
        'delete_description' => 'Os blocos que usam este menu ficam sem links. Esta ação não pode ser desfeita.',
    ],
    'notifications' => [
        'created' => 'Menu criado.',
        'saved' => 'Itens salvos.',
        'duplicated' => 'Menu duplicado.',
        'deleted' => 'Menu excluído.',
    ],
    'validation' => [
        'name' => 'Informe um nome de até 60 caracteres.',
        'label' => 'Todo item precisa de um rótulo de até 60 caracteres.',
        'link' => 'Destino do link inválido.',
        'anchor' => 'Use letras minúsculas, números e hífens na âncora.',
        'depth' => 'Subitens não podem ter subitens.',
    ],
];
