<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <h2 class="max-w-md mb-7 text-3xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="flex flex-wrap -m-2">
          @if ($elements['image'])
          <div class="w-auto p-2">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
          @endif
          <div class="flex-1 p-2">
            <div>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h3 class="font-semibold tracking-tight text-(--b-heading)">{{ $data['subtitle'] }}</h3>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="text-sm text-(--b-text) tracking-tight">{{ $data['extra_text'] }}</span>
              @endif
            </div>
          </div>
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap justify-center -m-10">
          @foreach ($data['items'] as $item)
          <div class="w-full lg:w-1/2 p-10">
            <h3 class="font-heading mb-4 text-6xl tracking-tighter text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="font-medium tracking-tight">{{ $item['text'] }}</p>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
