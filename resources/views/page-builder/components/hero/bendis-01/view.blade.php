<div class="overflow-x-clip">
  <div class="relative py-32 text-center bg-cover overflow-hidden">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-4xl mx-auto px-4">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-display mt-8 mb-8 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto'])
    </div>
  </div>
  @if ($elements['logos'] && filled($data['logos']))
  <div class="pb-container py-10">
    <div class="flex flex-wrap items-center justify-center -mx-2 -mb-12">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-6 w-32'])
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
