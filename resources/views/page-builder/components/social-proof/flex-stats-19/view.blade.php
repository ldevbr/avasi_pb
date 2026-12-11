<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['badge'] }}</span>
    @endif
    @if ($elements['extra_text'] && filled($data['extra_text']))
    <h3 class="mb-4 text-4xl md:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['extra_text'] }}</h3>
    @endif
    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
    <p class="mb-16 xl:mb-24 text-lg md:text-xl text-(--b-text) font-medium max-w-3xl">{{ $data['extra_text_2'] }}</p>
    @endif
    <div class="flex flex-wrap items-center -mx-4 text-center">
      <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
        <div class="flex flex-wrap justify-center -mx-4">
          <div class="w-full md:w-1/2 px-4 mb-8">
            <h2 class="mb-4 text-4xl lg:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h3 class="mb-2 text-lg md:text-xl text-(--b-heading) font-bold">{{ $data['subtitle'] }}</h3>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="text-(--b-text) font-medium">{{ $data['extra_text_3'] }}</p>
            @endif
          </div>
          <div class="w-full md:w-1/2 px-4 mb-8">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h2 class="mb-4 text-4xl lg:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['extra_text_4'] }}</h2>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="mb-2 text-lg md:text-xl text-(--b-heading) font-bold">{{ $data['extra_text_5'] }}</h3>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p class="text-(--b-text) font-medium">{{ $data['extra_text_6'] }}</p>
            @endif
          </div>
          <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <h2 class="mb-4 text-4xl lg:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['extra_text_7'] }}</h2>
            @endif
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <h3 class="mb-2 text-lg lg:text-xl text-(--b-heading) font-bold">{{ $data['extra_text_8'] }}</h3>
            @endif
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <p class="text-(--b-text) font-medium">{{ $data['extra_text_9'] }}</p>
            @endif
          </div>
          <div class="w-full md:w-1/2 px-4">
            @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
            <h2 class="mb-4 text-4xl lg:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['extra_text_10'] }}</h2>
            @endif
            @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
            <h3 class="mb-2 text-lg md:text-xl text-(--b-heading) font-bold">{{ $data['extra_text_11'] }}</h3>
            @endif
            @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
            <p class="text-(--b-text) font-medium">{{ $data['extra_text_12'] }}</p>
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
