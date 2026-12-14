<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 md:max-w-3xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="pb-container mb-20">
      <div class="flex flex-wrap -m-8">
        <div class="w-full md:flex-1 p-8">
          <div class="flex-wrap -m-8">
            @foreach ($data['testimonials'] as $item)
            <div class="w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-8 mx-auto size-12'])
                <h3 class="pb-quote mb-8 text-(--b-heading)">{{ $item['quote'] }}</h3>
                <p class="pb-heading mb-1.5 text-(--b-heading)">{{ $item['name'] }}</p>
                <p class="text-(--b-heading)">{{ $item['role'] }}</p>
              </div>
            </div>
            @endforeach
            </div>
        </div>
        <div class="hidden md:block w-auto p-8">
          <div class="w-px h-full bg-(--b-background)"></div>
        </div>
        <div class="w-full md:flex-1 p-8">
          <div class="flex flex-wrap -m-8">
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mb-8 mx-auto w-full aspect-[4/3] max-h-[40rem]'])
                <h3 class="pb-heading mb-8 text-(--b-heading)">{{ $item['title'] }}</h3>
                <p class="mb-1.5 text-(--b-heading)">{{ $item['text'] }}</p>
                <p class="text-(--b-heading)">{{ $item['extra_text'] }}</p>
              </div>
            </div>
            @endforeach
            @endif
            <div: class="w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-8 mx-auto w-full aspect-[4/3] max-h-[40rem]'])
                @endif
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <h3 class="pb-lead mb-8 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
                @endif
                @if ($elements['items_2'] && filled($data['items_2']))
                @foreach ($data['items_2'] as $item)
                <p class="mb-1.5 text-(--b-heading)">{{ $item['text'] }}</p>
                @endforeach
                @endif
                </div>
            </div:></div>
          </div>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap justify-center">
      <div class="w-auto">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
      </div>
    </div>
</div>
