<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="uppercase text-center text-(--b-accent) text-sm font-bold font-heading mb-4">{{ $data['badge'] }}</p>
    @endif
    <h1 class="text-center text-(--b-heading) text-4xl lg:text-5xl font-bold font-heading mb-24">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 p-4">
        <div class="flex flex-col justify-center items-stretch sm:items-start h-full">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h2 class="text-(--b-heading) text-4xl font-bold font-heading mb-6 max-w-sm">{{ $data['subtitle'] }}</h2>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-accent) text-lg mb-10 max-w-lg">{{ $data['extra_text'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary h-14 inline-flex items-center justify-center w-full sm:w-auto text-center py-4 px-6 border shadow-sm font-bold font-heading'])
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'lg:ml-auto w-full', 'placeholderClass' => 'lg:ml-auto w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
