<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-20 max-w-xl mx-auto">
      <h2 class="mb-5 font-heading font-bold text-6xl sm:text-7xl text-(--b-heading) text-center">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) text-base text-center">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-3">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="h-full py-9 px-7 text-center bg-(--b-surface) rounded-10">
          <h3 class="mb-8 font-heading text-xs text-(--b-heading) font-bold uppercase tracking-px">{{ $item['name'] }}</h3>
          <p class="mb-3 font-heading font-bold text-6xl sm:text-7xl text-(--b-heading)">{{ $item['price'] }}</p>
          <p class="mb-8 text-(--b-text)">{{ $item['period'] }}</p>
          <p class="mb-11 text-lg text-(--b-heading)">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary mb-4 font-heading font-semibold py-4 px-10 text-xs uppercase tracking-px border'])
          <p class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="relative h-full py-9 px-7 text-center bg-(--b-surface) overflow-hidden rounded-10">
          <div class="relative z-10">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mb-8 font-heading text-xs text-(--b-heading) font-bold uppercase tracking-px">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="mb-3 font-heading font-bold text-6xl sm:text-7xl text-(--b-heading)">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="group relative p-px mb-8 font-heading block w-full text-base text-(--b-background) font-bold bg-gradient-cyan overflow-hidden rounded-md">
              <div class="py-4 px-7 bg-(--b-surface) rounded-md">
                <p class="relative z-10 font-heading text-(--b-heading) text-xs tracking-px uppercase">{{ $data['extra_text_2'] }}</p>
              </div>
            </span>
            @endif
            </div>
        </div>
      </div>
      </div>
  </div>
</div>
