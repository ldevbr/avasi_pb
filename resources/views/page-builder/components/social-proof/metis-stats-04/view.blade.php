<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-3">
      <div class="w-full md:w-1/3 px-3 mb-6">
        <div class="p-6 shadow-sm bg-(--b-background) rounded-sm">
          <div class="flex justify-between">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="text-sm md:text-base text-(--b-text)">{{ $data['badge'] }}</p>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-xs py-1 px-2 rounded-full font-semibold text-(--b-accent) bg-(--b-accent)/10 uppercase">{{ $data['extra_text'] }}</span>
            @endif
          </div>
          <p class="text-3xl lg:text-4xl font-bold font-heading">{{ $data['title'] }}</p>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-sm md:text-base text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3 px-3 mb-6">
        <div class="p-6 shadow-sm bg-(--b-background) rounded-sm">
          <div class="flex justify-between">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-sm md:text-base text-(--b-text)">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="text-xs py-1 px-2 rounded-full font-semibold text-(--b-accent) bg-(--b-accent)/10 uppercase">{{ $data['extra_text_3'] }}</span>
            @endif
          </div>
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-3xl lg:text-4xl font-bold font-heading">{{ $data['extra_text_4'] }}</p>
          @endif
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <p class="text-sm md:text-base text-(--b-text)">{{ $data['extra_text_5'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3 px-3 mb-6">
        <div class="p-6 shadow-sm bg-(--b-background) rounded-sm">
          <div class="flex justify-between">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p class="text-sm md:text-base text-(--b-text)">{{ $data['extra_text_6'] }}</p>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <span class="text-xs py-1 px-2 rounded-full font-semibold text-(--b-accent) bg-(--b-accent)/10 uppercase">{{ $data['extra_text_7'] }}</span>
            @endif
          </div>
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <p class="text-3xl lg:text-4xl font-bold font-heading">{{ $data['extra_text_8'] }}</p>
          @endif
          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
          <p class="text-sm md:text-base text-(--b-text)">{{ $data['extra_text_9'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
