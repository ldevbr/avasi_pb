<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-4xl mb-16">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full shadow-xs">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap pb-16 -mx-4">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/3 px-4 mb-8">
        <div class="md:max-w-xs">
          <div class="inline-flex mb-6 items-center justify-center w-12 h-12 rounded-full bg-(--b-accent)">
          </div>
          <h3 class="pb-heading mb-6 text-(--b-heading)">{{ $item['question'] }}</h3>
          <p class="text-(--b-text)">{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    <div class="pb-card relative -mb-40 py-16 px-4 md:px-8 lg:px-16 bg-(--b-heading) overflow-hidden text-(--b-background)">
      <div class="relative max-w-max mx-auto text-center">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h3 class="mb-2 text-(--b-background)">{{ $data['extra_text'] }}</h3>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="mb-6 text-(--b-background)/70">{{ $data['extra_text_2'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto mb-2 md:mb-0 md:mr-4 border-transparent shadow-xs'])
      </div>
    </div>
  </div>
  <div class="h-64 bg-(--b-accent)"></div>
</div>
