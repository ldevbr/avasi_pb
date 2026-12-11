<div class="font-medium overflow-hidden overflow-x-clip">
  <div class="lg:grid lg:grid-cols-2 gap-8 xl:gap-36">
    @if ($elements['image'])
    <div class="px-10 py-24 lg:flex lg:items-center bg-(--b-surface) rounded-b-full">
      <div class="relative mx-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
    </div>
    @endif
    <div class="container mx-auto">
      <div class="max-w-4xl px-4 lg:pl-0 py-24 2xl:pt-44 2xl:pb-52">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="uppercase tracking-widest text-xs text-(--b-text) leading-4 mb-9 block text-center lg:text-left">{{ $data['badge'] }}</span>
        @endif
        <h2 class="font-heading text-9xl md:text-9xl xl:text-9xl leading-tight mb-20 xl:mb-36 text-center lg:text-left text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="grid gap-4 mb-20 xl:mb-24">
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
        <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-5 px-10 mx-auto lg:ml-0 text-xl leading-6 font-medium tracking-tighter font-heading'])</div>
      </div>
    </div>
  </div>
</div>
