<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 max-w-xl mx-auto">
      <h2 class="pb-title mb-5 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-3">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="pb-card h-full py-9 px-7 text-center bg-(--b-surface)">
          <h3 class="pb-heading mb-8 text-(--b-heading) uppercase">{{ $item['name'] }}</h3>
          <p class="pb-price mb-3 text-(--b-heading)">{{ $item['price'] }}</p>
          <p class="mb-8 text-(--b-text)">{{ $item['period'] }}</p>
          <p class="mb-11 text-(--b-heading)">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary mb-4'])
          <p class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="pb-card relative h-full py-9 px-7 text-center bg-(--b-surface) overflow-hidden">
          <div class="relative z-10">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="text-sm mb-8 text-(--b-heading) uppercase">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="mb-3 text-(--b-heading)">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="group relative p-px mb-8 font-heading block w-full text-base text-(--b-heading) font-bold overflow-hidden rounded-md">
              <div class="pb-card py-4 px-7 bg-(--b-surface)">
                <p class="text-sm relative z-10 text-(--b-heading) uppercase">{{ $data['extra_text_2'] }}</p>
              </div>
            </div>
            @endif
            </div>
        </div>
      </div>
      </div>
  </div>
</div>
