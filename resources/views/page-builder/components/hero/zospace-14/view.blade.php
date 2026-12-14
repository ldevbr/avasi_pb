<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="hidden lg:block absolute top-0 right-0 w-full max-w-sm 2xl:max-w-xl h-full bg-(--b-heading) text-(--b-background)">
    <div class="relative h-full w-full flex items-center">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative max-h-160 -ml-40 2xl:-ml-64 w-full aspect-[4/3] max-h-[40rem]'])
    </div>
  </div>
  @endif
  <div class="pb-container pb-20">
    <div class="lg:max-w-md mt-20 mb-20 lg:mb-40">
      <h2 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-12 lg:mb-24 text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="max-w-3xl flex flex-wrap items-center -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 lg:w-1/4 p-4">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 mx-auto w-32'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
