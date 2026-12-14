<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap xl:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-6 w-full aspect-[4/3] max-h-[40rem]'])
          @endif
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="pb-lead mb-1 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="text-(--b-text)">{{ $data['extra_text'] }}</span>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap justify-center -m-5 mb-12">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-5">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
          </div>
          @endforeach
          </div>
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="text-(--b-text) text-center">{{ $data['extra_text_2'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
