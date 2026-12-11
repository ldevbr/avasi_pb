<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl lg:max-w-2xl mx-auto text-center">
      <h2 class="font-heading text-6xl sm:text-9xl lg:text-9xl font-semibold mb-16 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-2xl mb-16 md:mb-32">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-col sm:flex-row justify-center">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span class="group relative inline-block h-16 w-full sm:w-48 mb-4 sm:mb-0 sm:mr-6 bg-(--b-heading) rounded-sm text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
              <span class="text-base font-semibold text-(--b-button-text) uppercase">{{ $data['extra_text'] }}</span>
            </div>
          </div>
        </span>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <span class="group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) rounded-sm text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
              <span class="text-base font-semibold text-(--b-button-text) uppercase">{{ $data['extra_text_2'] }}</span>
            </div>
          </div>
        </span>
        @endif
      </div>
    </div>
  </div>
</div>
