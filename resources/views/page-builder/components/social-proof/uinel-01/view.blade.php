<div class="relative overflow-hidden overflow-x-clip">
  <div class="ml-auto mb-12 lg:mb-0 md:pl-4 xl:pl-44 w-full md:w-1/2">
    <div class="container px-4 mx-auto">
      <div class="text-center md:text-left sm:max-w-md mx-auto">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block py-3 px-7 mt-6 md:mt-0 mb-10 text-lg font-medium font-heading leading-5 text-(--b-button-text) bg-(--b-accent)/10 border border-(--b-button-text)/20 rounded-4xl">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mb-10 xl:mb-16 text-9xl xl:text-9xl leading-tight text-(--b-heading) font-heading font-medium">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="leading-loose text-(--b-text)/70">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
  </div>
  @if ($elements['image'])
  <div class="md:absolute top-0 -left-1/2 lg:left-0 lg:h-full w-full lg:w-2/3 xl:w-auto lg:-ml-64">
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
  </div>
  @endif
</div>
