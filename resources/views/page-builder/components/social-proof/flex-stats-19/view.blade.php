<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <span class="pb-lead inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 uppercase rounded-full">{{ $data['subtitle'] }}</span>
    @endif
    @if ($elements['extra_text'] && filled($data['extra_text']))
    <h3 class="mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
    @endif
    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
    <p class="mb-16 xl:mb-24 text-(--b-text) max-w-3xl">{{ $data['extra_text_2'] }}</p>
    @endif
    <div class="flex flex-wrap items-center -mx-4 text-center">
      @if ($elements['stats'] && filled($data['stats']))
      <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
        <div class="flex flex-wrap justify-center -mx-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-8">
            <h2 class="pb-stat mb-4 text-(--b-heading)">{{ $item['value'] }}</h2>
            <h3 class="mb-2 text-(--b-heading)">{{ $item['label'] }}</h3>
            <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
          </div>
          @endforeach
          </div>
      </div>
      @endif
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto md:mr-0 w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
