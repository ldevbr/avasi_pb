<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'hidden md:block absolute top-0 right-0 w-32 xl:w-auto mt-24 xl:mt-0 -mr-8 xl:-mr-24 z-10', 'placeholderClass' => 'hidden md:block absolute top-0 right-0 w-32 xl:w-auto mt-24 xl:mt-0 -mr-8 xl:-mr-24 z-10 aspect-[4/3]'])
    @endforeach
    @endif
    <div class="relative text-center mb-20">
      <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl md:text-7xl font-medium text-(--b-heading) tracking-tight mb-8">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text) tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="relative max-w-sm mx-auto md:max-w-none">
      <div class="flex flex-wrap -mx-4 -mb-8">
        @foreach ($data['questions'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
          <div class="relative p-9 rounded-3xl overflow-hidden">
            <div class="relative">
              <h4 class="text-xl text-(--b-heading) font-medium tracking-tight mb-4">{{ $item['question'] }}</h4>
              <p class="text-(--b-heading) mb-4">{{ $item['answer'] }}</p>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary group inline-flex h-8 px-4 items-center justify-center text-xs font-medium bg-transparent border-2'])
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
