<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['avatars'] && filled($data['avatars']))
  @foreach ($data['avatars'] as $item)
  @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'lg:absolute bottom-0 left-0 mx-auto h-80 w-112 lg:w-auto lg:h-112 2xl:h-144 object-cover', 'placeholderClass' => 'lg:absolute bottom-0 left-0 mx-auto h-80 w-112 lg:w-auto lg:h-112 2xl:h-144 object-cover size-10 rounded-full'])
  @endforeach
  @endif
  <div class="container px-4 mx-auto pt-20">
    <div class="max-w-lg 2xl:max-w-3xl mx-auto text-center">
      @if ($elements['image'])
      <span class="inline-block mx-auto text-(--b-heading) text-xl font-bold">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-7', 'placeholderClass' => 'h-7 w-full'])
      </span>
      @endif
      <h2 class="my-8 text-6xl 2xl:text-7xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-14 text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-12 font-bold'])
    </div>
  </div>
</div>
