<div class="p-5 sm:p-10 overflow-x-clip">
  <div class="px-4 rounded-4xl">
    <div class="flex flex-col justify-center items-center h-full">
      <h1 class="mb-20 text-center text-(--b-heading) text-6xl sm:text-9xl xl:text-9xl font-semibold max-w-5xl mx-auto font-heading">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="bg-(--b-accent) rounded-4xl p-6 md:p-12">
        <p class="text-6xl sm:text-9xl md:text-9xl lg:text-9xl xl:text-9xl font-semibold tracking-tight text-(--b-button-text) text-center">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
  </div>
</div>
