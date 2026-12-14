<div class="overflow-x-clip">
  <div class="max-w-xl mx-auto text-center">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow pb-card inline-block py-1 px-3 bg-(--b-heading)/10 text-(--b-heading)">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mt-3 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="mt-6">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])</div>
  </div>
</div>
