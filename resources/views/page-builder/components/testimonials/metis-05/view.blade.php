<div class="bg-no-repeat overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-lg mx-auto mb-12 text-center">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      @endif
      <h2 class="pb-title my-2 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="overflow-hidden">
        <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="shrink-0 w-full md:w-1/3 p-10 snap-start">
              <div class="pb-card p-8 mb-6 bg-(--b-background) shadow-sm md:opacity-25 hover:opacity-100 transition duration-200">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])
                <p class="pb-quote my-4 text-(--b-text)">{{ $item['quote'] }}</p>
                <div class="flex items-center">
                  @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'h-16 w-16 rounded-full'])
                  <div class="pl-4">
                    <p class="pb-heading">{{ $item['name'] }}</p>
                    <p class="text-(--b-accent)">{{ $item['role'] }}</p>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            </div>
    </div>
    <div class="flex justify-center space-x-2">
    </div>
  </div>
</div>
