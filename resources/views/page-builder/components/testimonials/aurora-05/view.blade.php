<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-flex items-center h-6 mb-16 px-2 text-xs uppercase font-medium text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['badge'] }}</span>
        @endif
        <div>
            <h1 class="font-heading tracking-tight text-3xl sm:text-4xl sm:text-5xl font-semibold text-(--b-heading) mb-16">{{ $data['title'] }} <span class="inline-block ml-2 pb-px px-2 bg-(--b-accent) text-(--b-accent) rounded-lg">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
            <div class="mb-16">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <span class="block text-xl font-semibold text-(--b-heading)">{{ $data['subtitle'] }}</span>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="text-base text-(--b-heading)">{{ $data['extra_text'] }}</span>
              @endif
            </div>
        </div>
        <div class="visibility-item">
            <h1 class="font-heading tracking-tight text-3xl sm:text-4xl sm:text-5xl font-semibold text-(--b-heading) mb-16">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span>{{ $data['extra_text_2'] }}</span>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="inline-block ml-2 pb-px px-2 bg-(--b-accent) text-(--b-accent) rounded-lg">{{ $data['extra_text_3'] }}</span>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <span>{{ $data['extra_text_4'] }}</span>
              @endif
            </h1>
            <div class="mb-16">
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="block text-xl font-semibold text-(--b-heading)">{{ $data['extra_text_5'] }}</span>
              @endif
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <span class="text-base text-(--b-heading)">{{ $data['extra_text_6'] }}</span>
              @endif
            </div>
        </div>
        <div class="visibility-item">
            <h1 class="font-heading tracking-tight text-3xl sm:text-4xl sm:text-5xl font-semibold text-(--b-heading) mb-16">
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <span>{{ $data['extra_text_7'] }}</span>
              @endif
              @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
              <span class="inline-block ml-2 pb-px px-2 bg-(--b-accent) text-(--b-accent) rounded-lg">{{ $data['extra_text_8'] }}</span>
              @endif
              @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
              <span>{{ $data['extra_text_9'] }}</span>
              @endif
            </h1>
            <div class="mb-16">
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <span class="block text-xl font-semibold text-(--b-heading)">{{ $data['extra_text_10'] }}</span>
              @endif
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <span class="text-base text-(--b-heading)">{{ $data['extra_text_11'] }}</span>
              @endif
            </div>
        </div>
      <div class="flex justify-center items-center">
      </div>
    </div>
  </div>
</div>
