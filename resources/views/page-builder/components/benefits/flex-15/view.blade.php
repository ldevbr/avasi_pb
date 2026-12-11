<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
        <div class="relative mx-auto md:ml-0">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
      <div class="w-full md:w-1/2 px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full shadow-xs">{{ $data['badge'] }}</span>
        @endif
        <h1 class="mb-8 text-4xl md:text-5xl leading-tight text-(--b-heading) font-bold tracking-tighter">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-6 text-lg md:text-xl text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-5 w-full md:w-auto text-base leading-4 font-medium text-center shadow-xs'])
      </div>
    </div>
  </div>
</div>
