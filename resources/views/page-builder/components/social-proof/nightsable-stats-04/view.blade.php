<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-8 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <div class="flex flex-wrap -m-11">
        <div class="w-full md:w-1/2 lg:w-1/4 p-11">
          <div class="text-center">
            <h3 class="mb-1.5 text-7xl text-(--b-heading) tracking-4xl">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4 p-11">
          <div class="text-center">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mb-1.5 text-7xl text-(--b-heading) tracking-4xl">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4 p-11">
          <div class="text-center">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h3 class="mb-1.5 text-7xl text-(--b-heading) tracking-4xl">{{ $data['extra_text_3'] }}</h3>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="text-(--b-text)">{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4 p-11">
          <div class="text-center">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="mb-1.5 text-7xl text-(--b-heading) tracking-4xl">{{ $data['extra_text_5'] }}</h3>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p class="text-(--b-text)">{{ $data['extra_text_6'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
