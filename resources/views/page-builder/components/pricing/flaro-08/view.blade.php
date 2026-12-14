<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-24 text-center md:max-w-xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="pb-container mb-24">
      <div class="flex flex-wrap -m-4">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/3 p-4">
          <div class="pb-card flex flex-col px-9 pt-8 pb-9 h-full bg-(--b-background)/90 border-(--b-text)/20">
            <div>
              <span class="pb-heading mb-9 inline-block text-(--b-accent) uppercase">{{ $item['title'] }}</span>
              <h3 class="mb-1 text-(--b-heading)">{{ $item['text'] }}</h3>
              <p class="text-sm mb-6 text-(--b-text)">{{ $item['extra_text'] }}</p>
              <p class="mb-9 text-(--b-text)">{{ $item['extra_text_2'] }}</p>
            </div>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full ease-in-out'])
          </div>
        </div>
        @endforeach
        @endif
        <div class="w-full md:w-1/3 p-4">
          <div class="pb-card relative flex flex-col px-9 pt-8 pb-9 h-full bg-(--b-background)/90 border-(--b-text)/20 shadow-2xl">
            <div class="relative z-10">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <span class="pb-lead mb-9 inline-block text-(--b-accent) uppercase">{{ $data['subtitle'] }}</span>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mb-1 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              @foreach ($data['items_2'] as $item)
              <p class="text-sm mb-6 text-(--b-text)">{{ $item['text'] }}</p>
              @endforeach
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full ease-in-out'])
            </div>
          </div>
        </div>
        </div>
    </div>
    @if ($elements['note'] && filled($data['note']))
    <p class="text-sm mb-4 text-(--b-text) text-center">{{ $data['note'] }}</p>
    @endif
    <div class="flex flex-wrap justify-center">
      @if ($elements['logos'] && filled($data['logos']))
      @foreach ($data['logos'] as $item)
      <div class="w-auto">
        <span>
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </span>
      </div>
      @endforeach
      @endif
      @if ($elements['image'])
      <div class="w-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      </div>
  </div>
</div>
