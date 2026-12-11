<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-xl">
          <h2 class="font-heading mb-5 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-10 text-xl tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-5 py-4 font-semibold tracking-tight'])
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="relative mx-auto md:mr-0 overflow-hidden rounded-2xl">
          @if ($elements['note'] && filled($data['note']))
          <div class="absolute bottom-0 left-0 p-8 w-full text-center py-8 z-10">
            @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
            <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
            @endif
            <p class="max-w-xs mx-auto text-xl text-(--b-background) font-semibold relative">{{ $data['note'] }}</p>
          </div>
          @endif
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:scale-105 transition duration-500 w-full', 'placeholderClass' => 'transform hover:scale-105 transition duration-500 w-full aspect-[4/3]'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
