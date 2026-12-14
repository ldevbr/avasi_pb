<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl lg:max-w-2xl mx-auto text-center">
      <h2 class="pb-title mb-16 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-16 md:mb-32">{{ $data['subtitle'] }}</p>
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-col sm:flex-row justify-center">
        @foreach ($data['items'] as $item)
        <div class="pb-card group relative inline-block h-16 w-full sm:w-48 mb-4 sm:mb-0 sm:mr-6 bg-(--b-heading) text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
              <span class="text-(--b-button-text) uppercase">{{ $item['text'] }}</span>
            </div>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
