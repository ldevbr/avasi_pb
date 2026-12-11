<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-5 text-6xl md:text-7xl font-bold font-heading text-center tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-16 text-lg text-(--b-text) text-center font-medium leading-normal md:max-w-2xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="md:max-w-2xl mx-auto bg-(--b-background) rounded-4xl shadow-2xl">
      <div class="flex flex-wrap justify-center items-center">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full md:flex-1">
          <div class="text-center p-8 md:px-16 md:pt-9 md:pb-11">
            <p class="mb-4 text-(--b-accent) font-semibold leading-normal">{{ $item['title'] }}</p>
            <h2 class="mb-4 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none text-(--b-heading)">{{ $item['text'] }}</h2>
            <p class="text-(--b-heading) font-medium leading-snug">{{ $item['extra_text'] }}</p>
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
