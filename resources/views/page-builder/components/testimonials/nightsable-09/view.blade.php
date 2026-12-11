<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-3xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
    </div>
    <div class="mb-20 md:max-w-5xl mx-auto">
      <div class="flex flex-wrap -m-8">
        <div class="w-full md:flex-1 p-8">
          <div class="flex-wrap -m-8">
            @foreach ($data['testimonials'] as $item)
            <div class="w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mb-8 mx-auto', 'placeholderClass' => 'mb-8 mx-auto size-10 rounded-full'])
                <h3 class="mb-8 text-2xl text-(--b-heading) tracking-tighter leading-tight">{{ $item['quote'] }}</h3>
                <p class="mb-1.5 font-light text-(--b-heading)">{{ $item['name'] }}</p>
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
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mb-8 mx-auto w-full', 'placeholderClass' => 'mb-8 mx-auto w-full aspect-[4/3]'])
                <h3 class="mb-8 text-2xl text-(--b-heading) tracking-tighter leading-tight">{{ $item['title'] }}</h3>
                <p class="mb-1.5 font-light text-(--b-heading)">{{ $item['text'] }}</p>
                <p class="text-(--b-heading)">{{ $item['extra_text'] }}</p>
              </div>
            </div>
            @endforeach
            @endif
            <div: class="hidden w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-8 mx-auto w-full', 'placeholderClass' => 'mb-8 mx-auto w-full aspect-[4/3]'])
                @endif
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <h3 class="mb-8 text-2xl text-(--b-heading) tracking-tighter leading-tight">{{ $data['subtitle'] }}</h3>
                @endif
                @if ($elements['items_2'] && filled($data['items_2']))
                @foreach ($data['items_2'] as $item)
                <p class="mb-1.5 font-light text-(--b-heading)">{{ $item['text'] }}</p>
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
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-16 py-4 tracking-tighter border-2'])
      </div>
    </div>
</div>
