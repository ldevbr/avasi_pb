<div class="bg-no-repeat overflow-x-clip">
  <div class="max-w-7xl px-4 mx-auto">
    <div class="max-w-lg mx-auto mb-12 text-center">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
      @endif
      <h2 class="my-2 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="overflow-hidden">
        <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="shrink-0 w-full md:w-1/3 p-10 snap-start">
              <div class="p-8 mb-6 bg-(--b-background) shadow-sm rounded-sm md:opacity-25 hover:opacity-100 transition duration-200">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
                <p class="my-4 leading-loose text-(--b-text)">{{ $item['quote'] }}</p>
                <div class="flex items-center">
                  @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'h-16 w-16 rounded-full object-cover', 'placeholderClass' => 'h-16 w-16 rounded-full object-cover size-10'])
                  <div class="pl-4">
                    <p class="text-xl">{{ $item['name'] }}</p>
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
