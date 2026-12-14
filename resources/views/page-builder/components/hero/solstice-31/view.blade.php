<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-display mt-12 mb-6 text-center text-(--b-heading) max-w-2xl mx-auto">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead text-(--b-accent) text-center mb-10 max-w-xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex justify-center mb-24">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto shadow-sm'])</div>
    @if ($elements['images'] && filled($data['images']))
    <div class="flex flex-wrap">
      @foreach ($data['images'] as $item)
      <div class="w-full lg:w-1/3 p-4">
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto h-full w-full'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
