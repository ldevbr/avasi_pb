<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="hidden lg:block absolute top-0 right-0 w-full max-w-sm 2xl:max-w-xl h-full bg-(--b-heading) text-(--b-background)">
    <div class="relative h-full w-full flex items-center">
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative max-h-160 -ml-40 2xl:-ml-64 w-full', 'placeholderClass' => 'relative max-h-160 -ml-40 2xl:-ml-64 w-full aspect-[4/3]'])
    </div>
  </div>
  @endif
  <div class="container px-4 pb-20 mx-auto">
    <div class="lg:max-w-md mt-20 mb-20 lg:mb-40">
      <h2 class="mb-12 text-6xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-12 lg:mb-24 text-xl text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-12 py-5 font-bold'])
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="max-w-3xl flex flex-wrap items-center -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 lg:w-1/4 p-4">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6 mx-auto', 'placeholderClass' => 'h-6 mx-auto h-8 w-28'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
