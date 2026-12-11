<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['badge'] }}</span>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h3 class="mb-12 text-4xl md:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['extra_text'] }}</h3>
        @endif
        <div class="flex flex-wrap justify-center -mx-4 text-center">
          <div class="w-full md:w-1/2 px-4 mb-8">
            <h2 class="mb-4 text-4xl lg:text-5xl text-(--b-accent) font-bold tracking-tighter">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h3 class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['subtitle'] }}</h3>
            @endif
          </div>
          <div class="w-full md:w-1/2 px-4 mb-8">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h2 class="mb-4 text-4xl lg:text-5xl text-(--b-accent) font-bold tracking-tighter">{{ $data['extra_text_2'] }}</h2>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h3 class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['extra_text_3'] }}</h3>
            @endif
          </div>
          <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h2 class="mb-4 text-4xl lg:text-5xl text-(--b-accent) font-bold tracking-tighter">{{ $data['extra_text_4'] }}</h2>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['extra_text_5'] }}</h3>
            @endif
          </div>
          <div class="w-full md:w-1/2 px-4">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <h2 class="mb-4 text-4xl lg:text-5xl text-(--b-accent) font-bold tracking-tighter">{{ $data['extra_text_6'] }}</h2>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <h3 class="text-lg md:text-xl text-(--b-text) font-medium">{{ $data['extra_text_7'] }}</h3>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto md:mr-0 w-full', 'placeholderClass' => 'mx-auto md:mr-0 w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
