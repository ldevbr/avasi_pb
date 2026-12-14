<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['avatars'] && filled($data['avatars']))
  @foreach ($data['avatars'] as $item)
  @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'lg:absolute bottom-0 left-0 mx-auto h-80 w-112 lg:h-112 2xl:h-144'])
  @endforeach
  @endif
  <div class="pb-container pt-20">
    <div class="max-w-lg 2xl:max-w-3xl mx-auto text-center">
      @if ($elements['image'])
      <span class="inline-block mx-auto text-(--b-heading) text-xl font-bold">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-7 w-full'])
      </span>
      @endif
      <h2 class="pb-title my-8 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-14 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
  </div>
</div>
