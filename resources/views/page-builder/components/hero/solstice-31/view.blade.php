<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h1 class="mt-12 mb-6 text-center text-5xl lg:text-7xl text-(--b-heading) font-bold font-heading max-w-2xl mx-auto">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-(--b-accent) text-lg text-center mb-10 max-w-xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex justify-center mb-24">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto text-center h-16 inline-flex items-center justify-center py-4 px-6 border shadow-sm text-sm font-semibold'])</div>
    @if ($elements['images'] && filled($data['images']))
    <div class="flex flex-wrap">
      @foreach ($data['images'] as $item)
      <div class="w-full lg:w-1/3 p-4">
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto h-full', 'placeholderClass' => 'mx-auto h-full w-full'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
