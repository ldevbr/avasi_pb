<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto">
      <h2 class="mb-5 font-heading font-bold text-6xl sm:text-8xl xl:text-9xl text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-20 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="p-px bg-gradient-cyan rounded-10 shadow-2xl">
        <div class="p-12 text-center rounded-10 bg-(--b-background)">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-7 font-heading text-xs font-semibold text-(--b-heading) uppercase tracking-px">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-4 font-heading font-semibold text-5xl text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="group relative mb-6 px-16 py-3.5 font-heading bg-(--b-heading) text-base font-bold text-(--b-background) overflow-hidden rounded-md">
            <p class="relative z-10">{{ $data['extra_text_2'] }}</p>
          </span>
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
