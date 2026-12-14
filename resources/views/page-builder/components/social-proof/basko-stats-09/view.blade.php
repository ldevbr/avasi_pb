<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <h2 class="pb-title max-w-md mb-7 text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="flex flex-wrap -m-2">
          @if ($elements['image'])
          <div class="w-auto p-2">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          @endif
          <div class="flex-1 p-2">
            <div>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h3 class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</h3>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="text-sm text-(--b-text)">{{ $data['extra_text'] }}</span>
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
            <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
            <p>{{ $item['text'] }}</p>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
