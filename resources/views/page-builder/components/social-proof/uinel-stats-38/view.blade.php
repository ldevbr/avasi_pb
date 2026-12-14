<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card px-8 md:px-12 lg:px-16 pt-14 pb-12 sm:pb-16 mb-6 bg-(--b-background)">
      <h3 class="pb-title mb-3 text-(--b-accent)">{{ $data['title'] }}</h3>
      <div class="flex items-center mb-4">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead">{{ $data['subtitle'] }}</span>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span class="inline-block px-2 py-1 ml-4 text-(--b-button-text) bg-(--b-accent)/70 rounded-full">{{ $data['extra_text'] }}</span>
        @endif
      </div>
      <div class="relative w-full h-1 mb-3 bg-(--b-accent)/10 rounded-full">
      </div>
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <span class="text-sm text-(--b-text)">{{ $data['extra_text_2'] }}</span>
      @endif
    </div>
    <div class="pb-card px-8 md:px-12 lg:px-16 pt-14 pb-12 sm:pb-16 bg-(--b-background)">
      @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
      <h3 class="mb-3 text-(--b-accent)">{{ $data['extra_text_3'] }}</h3>
      @endif
      <div class="flex items-center mb-10">
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <span>{{ $data['extra_text_4'] }}</span>
        @endif
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <span class="inline-block px-2 py-1 ml-4 text-(--b-button-text) bg-(--b-accent)/70 rounded-full">{{ $data['extra_text_5'] }}</span>
        @endif
      </div>
      <div class=""></div>
    </div>
  </div>
</div>
