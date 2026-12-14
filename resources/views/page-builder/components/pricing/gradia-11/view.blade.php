<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl mx-auto">
      <h2 class="pb-title mb-5 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-20 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="p-px shadow-2xl">
        <div class="pb-card p-12 text-center bg-(--b-background)">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="text-sm mb-7 text-(--b-heading) uppercase">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <div class="pb-card group relative mb-6 px-16 py-3.5 font-heading bg-(--b-heading) text-base font-bold text-(--b-background) overflow-hidden">
            <p class="relative z-10">{{ $data['extra_text_2'] }}</p>
          </div>
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
