<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap -m-1.5">
          @foreach ($data['benefits'] as $item)
          <div class="w-full p-1.5">
            <div class="md:max-w-md">
              <div class="px-10 py-12 bg-gradient-radial-dark cursor-pointer rounded-4xl">
                <h3 class="mb-6 text-3xl text-(--b-heading) tracking-tighter-xl">{{ $item['title'] }}</h3>
                <p class="text-(--b-heading)/60">{{ $item['text'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['images'] && filled($data['images']))
      <div class="w-full md:w-1/2 p-8">
        @foreach ($data['images'] as $item)
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto md:mr-0 w-full', 'placeholderClass' => 'mx-auto md:mr-0 w-full aspect-[4/3]'])
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
