<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 uppercase rounded-full">{{ $data['subtitle'] }}</span>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h3 class="mb-12 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
        @endif
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap justify-center -mx-4 text-center">
          @foreach ($data['stats'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-8">
            <h2 class="pb-stat mb-4 text-(--b-accent)">{{ $item['value'] }}</h2>
            <h3 class="text-(--b-text)">{{ $item['label'] }}</h3>
          </div>
          @endforeach
          </div>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto md:mr-0 w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
