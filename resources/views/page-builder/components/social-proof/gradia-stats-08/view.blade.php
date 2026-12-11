<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-5">
      <div class="w-full md:w-1/2 xl:w-1/4 p-5">
        <div class="p-7 bg-(--b-background) rounded-10">
          <h2 class="mb-4 font-heading font-bold text-8xl sm:text-9xl text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-10 text-(--b-text) text-base">{{ $data['subtitle'] }}</p>
          @endif<span class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="mb-1">{{ $data['extra_text'] }}</p>
            @endif
            <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px bg-gradient-cyan transition ease-in-out duration-500"></div></span>
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-5">
        <div class="p-7 bg-(--b-background) rounded-10">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h2 class="mb-4 font-heading font-bold text-8xl sm:text-9xl text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <p class="mb-10 text-(--b-text) text-base">{{ $data['extra_text_3'] }}</p>
          @endif<span class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="mb-1">{{ $data['extra_text_4'] }}</p>
            @endif
            <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px bg-gradient-cyan transition ease-in-out duration-500"></div></span>
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-5">
        <div class="p-7 bg-(--b-background) rounded-10">
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h2 class="mb-4 font-heading font-bold text-8xl sm:text-9xl text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
          @endif
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <p class="mb-10 text-(--b-text) text-base">{{ $data['extra_text_6'] }}</p>
          @endif<span class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <p class="mb-1">{{ $data['extra_text_7'] }}</p>
            @endif
            <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px bg-gradient-cyan transition ease-in-out duration-500"></div></span>
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-5">
        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
        <h2 class="mb-4 font-bold font-heading text-4xl text-(--b-heading)">{{ $data['extra_text_8'] }}</h2>
        @endif
        @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
        <p class="mb-7 text-base text-(--b-text)">{{ $data['extra_text_9'] }}</p>
        @endif
        @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
        <span class="group p-0.5 mb-8 font-heading block w-full md:w-auto text-base text-(--b-heading) font-bold bg-(--b-background) hover:bg-(--b-surface) bg-gradient-cyan overflow-hidden rounded-md">
          <div class="relative py-3.5 px-7 bg-(--b-background) rounded-sm">
            <p class="relative z-10">{{ $data['extra_text_10'] }}</p>
          </div>
        </span>
        @endif
      </div>
    </div>
  </div>
</div>
