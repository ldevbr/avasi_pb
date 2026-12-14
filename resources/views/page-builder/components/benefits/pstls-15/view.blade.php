<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mx-auto mb-16 text-center">
      <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="py-12 px-6 lg:p-20 bg-(--b-background)">@include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mb-6 w-full aspect-[4/3] max-h-[40rem]'])
          <h5 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h5>
          <p class="max-w-xs text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="py-12 px-6 lg:p-20 bg-(--b-background)">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h5 class="mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h5>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="max-w-xs text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
