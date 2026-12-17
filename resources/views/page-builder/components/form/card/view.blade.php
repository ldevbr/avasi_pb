@php($inline = $data['layout'] === 'inline')
<div @class(['pb-container', 'max-w-5xl' => $inline, 'max-w-xl' => ! $inline])>
    @if (($elements['title'] && filled($data['title'])) || ($elements['subtitle'] && filled($data['subtitle'])))
        @include('page-builder.partials.heading', ['class' => 'mb-8'])
    @endif
    @include('page-builder.partials.lead-form', ['inline' => $inline])
</div>
