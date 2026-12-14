<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-5 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-16 text-(--b-text) text-center md:max-w-2xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="pb-card md:max-w-2xl mx-auto bg-(--b-background) shadow-2xl">
      <div class="flex flex-wrap justify-center items-center">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full md:flex-1">
          <div class="text-center p-8 md:px-16 md:pt-9 md:pb-11">
            <p class="pb-heading mb-4 text-(--b-accent)">{{ $item['title'] }}</p>
            <h2 class="mb-4 text-(--b-heading)">{{ $item['text'] }}</h2>
            <p class="text-(--b-heading)">{{ $item['extra_text'] }}</p>
          </div>
        </div>
        @endforeach
        @endif
        <div class="w-auto">
          <div class="h-px w-14 md:w-px md:h-14 bg-(--b-surface)"></div>
        </div>
        </div>
    </div>
  </div>
</div>
