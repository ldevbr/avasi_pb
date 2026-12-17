<div class="pb-container">
    @if ($elements['title'] && filled($data['title']))
        <p class="text-center text-sm font-semibold tracking-wide text-(--b-heading) uppercase">{{ $data['title'] }}</p>
    @endif
    @include('page-builder.partials.logos', ['logos' => $data['logos'], 'class' => 'mt-8 flex flex-wrap items-center justify-center gap-x-12 gap-y-6'])
</div>
