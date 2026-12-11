<div class="overflow-x-clip">
  <div class="max-w-xl mx-auto text-center">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="inline-block py-1 px-3 bg-(--b-accent) text-xs text-(--b-button-text) font-semibold rounded-xl">{{ $data['badge'] }}</span>
    @endif
    <h2 class="mt-3 text-3xl md:text-4xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
    <div class="mt-6">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block text-xs py-4 px-8 font-semibold leading-none border'])</div>
  </div>
</div>
