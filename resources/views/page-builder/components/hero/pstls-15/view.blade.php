<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="flex flex-wrap -mx-4 mb-20 items-center">
      <div class="w-full lg:w-1/2 xl:w-2/3 px-4 mb-8 lg:mb-0">
        <h1 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full md:w-auto'])
      </div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <div class="w-full lg:w-1/2 xl:w-1/3 px-4">
        <p class="max-w-sm">{{ $data['extra_text'] }}</p>
      </div>
      @endif
    </div>
    <div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full mb-10 aspect-[4/3] max-h-[40rem]'])
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="flex justify-center">
        @foreach ($data['items'] as $item)
        <h5 class="text-(--b-heading)">{{ $item['text'] }}</h5>
        @endforeach
        @if ($elements['image_2'])
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'mx-5 w-full aspect-[4/3] max-h-[40rem]'])
        @endif
        </div>
      @endif
    </div>
  </div>
</div>
