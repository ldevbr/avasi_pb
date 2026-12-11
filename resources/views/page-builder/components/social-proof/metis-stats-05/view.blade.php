<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:flex-nowrap shadow-sm rounded-sm">
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 py-6 text-center border-b lg:border-b-0 md:border-r">
        <p class="text-md lg:text-base text-(--b-text)">
          @if ($elements['badge'] && filled($data['badge']))
          <span>{{ $data['badge'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="text-xs py-1 px-2 ml-1 font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text'] }}</span>
          @endif
        </p>
        <p class="my-1 text-3xl lg:text-4xl font-bold font-heading">{{ $data['title'] }}</p>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="text-xs lg:text-base text-(--b-text)">{{ $data['subtitle'] }}</span>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 py-6 text-center border-b lg:border-b-0 md:border-r">
        <p class="text-md lg:text-base text-(--b-text)">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span>{{ $data['extra_text_2'] }}</span>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <span class="text-xs py-1 px-2 ml-1 font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_3'] }}</span>
          @endif
        </p>
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <p class="my-1 text-3xl lg:text-4xl font-bold font-heading">{{ $data['extra_text_4'] }}</p>
        @endif
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <span class="text-xs lg:text-base text-(--b-text)">{{ $data['extra_text_5'] }}</span>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 py-6 text-center border-b md:border-b-0 md:border-r">
        <p class="text-md lg:text-base text-(--b-text)">
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <span>{{ $data['extra_text_6'] }}</span>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <span class="text-xs py-1 px-2 ml-1 font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_7'] }}</span>
          @endif
        </p>
        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
        <p class="my-1 text-3xl lg:text-4xl font-bold font-heading">{{ $data['extra_text_8'] }}</p>
        @endif
        @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
        <span class="text-xs lg:text-base text-(--b-text)">{{ $data['extra_text_9'] }}</span>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 py-6 text-center">
        <p class="text-md lg:text-base text-(--b-text)">
          @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
          <span>{{ $data['extra_text_10'] }}</span>
          @endif
          @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
          <span class="text-xs py-1 px-2 ml-1 font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_11'] }}</span>
          @endif
        </p>
        @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
        <p class="my-1 text-3xl lg:text-4xl font-bold font-heading">{{ $data['extra_text_12'] }}</p>
        @endif
        @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
        <span class="text-xs lg:text-base text-(--b-text)">{{ $data['extra_text_13'] }}</span>
        @endif
      </div>
    </div>
  </div>
</div>
