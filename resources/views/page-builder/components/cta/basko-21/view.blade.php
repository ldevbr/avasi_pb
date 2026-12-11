<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-xl">
          <h2 class="font-heading mb-6 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-xl tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-5 py-4 font-semibold tracking-tight'])
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="relative overflow-hidden rounded-2xl">
          @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
          <img src="{{ $backgroundUrl }}" alt="" class="mix-blend-color absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
          <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
          @endif
          @if ($elements['avatars'] && filled($data['avatars']))
          <div class="flex flex-wrap gap-px relative">
            @foreach ($data['avatars'] as $item)
            <div class="w-auto">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
