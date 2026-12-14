<div class="relative overflow-x-clip">
  <div class="pb-container relative">
    <div class="max-w-3xl mx-auto text-center">
      <h3 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h3>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link relative group inline-block h-12 mb-8 px-6 py-3 text-center transition duration-200 overflow-hidden'])
      @if ($elements['note'] && filled($data['note']))
      <span class="block text-(--b-heading)">{{ $data['note'] }}</span>
      @endif
    </div>
  </div>
</div>
