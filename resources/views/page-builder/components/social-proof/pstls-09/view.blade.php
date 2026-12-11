<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto mb-20">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
        <h2 class="max-w-md mx-auto text-4xl md:text-5xl font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-1/2 px-4">
        <p class="max-w-md mx-auto leading-8">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
  </div>
  <div class="py-12 w-full relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    <div class="container px-4 mx-auto relative">
      <div class="flex flex-wrap -mx-4 -mb-14">
        @foreach ($data['logos'] as $item)
        <div class="w-full md:w-1/3 lg:w-1/6 px-4 mb-14">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])</div>
        @endforeach
        </div>
    </div>
  </div>
</div>
