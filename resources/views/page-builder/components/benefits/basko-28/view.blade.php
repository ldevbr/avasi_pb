<div class="overflow-hidden overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="flex flex-wrap -m-8 relative">
    @if ($elements['images'] && filled($data['images']))
    <div class="w-full md:w-5/12 p-8">
      <div class="relative h-full overflow-hidden">
        @foreach ($data['images'] as $item)
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'absolute bottom-0 left-0 z-50 w-full', 'placeholderClass' => 'absolute bottom-0 left-0 z-50 w-full aspect-[4/3]'])
        @endforeach
        </div>
    </div>
    @endif
    <div class="w-full md:flex-1 p-8">
      <div class="flex flex-col justify-center pb-16 md:pb-0 h-full">
        <div class="p-4 max-w-xl mx-auto">
          <h3 class="font-heading mb-6 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-xl text-(--b-heading) tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight'])
        </div>
      </div>
    </div>
  </div>
</div>
