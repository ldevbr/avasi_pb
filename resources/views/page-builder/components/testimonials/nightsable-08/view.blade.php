<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="relative z-10 container px-4 mx-auto">
    <div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-8 w-full', 'placeholderClass' => 'mb-8 w-full aspect-[4/3]'])
      @endif
      <h2 class="mb-8 text-3xl text-(--b-heading) tracking-tighter leading-normal md:max-w-3xl">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
  </div>
</div>
