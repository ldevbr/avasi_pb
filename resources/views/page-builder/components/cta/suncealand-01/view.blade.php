<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="max-w-xs md:max-w-md lg:max-w-lg">
      <h2 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-14">{{ $data['subtitle'] }}</p>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <div class="pb-card group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) text-(--b-background)">
        <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
          <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-background) border-2 border-(--b-text)/20">
            <span class="uppercase">{{ $data['extra_text'] }}</span>
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
