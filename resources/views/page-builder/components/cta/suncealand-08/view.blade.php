<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="max-w-2xl 2xl:max-w-6xl">
      <h2 class="font-heading text-6xl sm:text-7xl sm:text-9xl 2xl:text-9xl font-semibold text-(--b-heading) mb-22">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <span class="group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) rounded-sm text-(--b-background)">
        <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
          <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
            <span class="text-base font-semibold uppercase">{{ $data['subtitle'] }}</span>
          </div>
        </div>
      </span>
      @endif
    </div>
  </div>
</div>
