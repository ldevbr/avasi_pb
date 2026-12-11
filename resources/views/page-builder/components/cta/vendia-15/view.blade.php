<div class="relative overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="max-w-3xl mx-auto text-center">
      <h3 class="font-heading text-4xl sm:text-5xl font-bold text-(--b-heading) mb-8">{{ $data['title'] }}</h3>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'relative group inline-block h-12 mb-8 px-6 py-3 text-center font-bold text-(--b-background) transition duration-200 overflow-hidden'])
      @if ($elements['note'] && filled($data['note']))
      <span class="block text-(--b-heading) font-medium">{{ $data['note'] }}</span>
      @endif
    </div>
  </div>
</div>
