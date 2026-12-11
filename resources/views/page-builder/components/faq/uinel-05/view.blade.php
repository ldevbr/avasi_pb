<div class="font-medium overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="uppercase tracking-widest text-xs text-(--b-text) leading-4 mb-9 block text-center">{{ $data['badge'] }}</span>
    @endif
    <h2 class="font-heading text-9xl md:text-9xl xl:text-9xl leading-tight mb-20 xl:mb-36 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="grid lg:grid-cols-2 gap-20">
      <div class="grid gap-4">
        @foreach ($data['questions'] as $item)
        <div>
            <div class="hidden mx-auto w-3/4 md:w-80 md:ml-16 bg-(--b-accent)"></div>
            <span class="w-full border border-(--b-text)/10 rounded-3xl py-9 px-6 md:px-16">
                <div class="flex items-start justify-between">
                    <h3 class="font-heading text-left text-4xl leading-tighter leading-10 mr-16 text-(--b-heading)">{{ $item['question'] }}</h3>
                    <span class="inline-block transform">
                    </span>
                </div>
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-left font-normal leading-6 mt-5">{{ $item['answer'] }}</p>
                </div>
            </span>
        </div>
        @endforeach
        </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      @endif
    </div>
  </div>
</div>
