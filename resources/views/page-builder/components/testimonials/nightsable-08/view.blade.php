<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
  @endif
  <div class="pb-container relative z-10">
    <div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-8 w-full aspect-[4/3] max-h-[40rem]'])
      @endif
      <h2 class="pb-title mb-8 text-(--b-heading) md:max-w-3xl">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
  </div>
</div>
