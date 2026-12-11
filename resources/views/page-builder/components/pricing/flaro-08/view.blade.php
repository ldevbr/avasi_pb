<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-24 text-6xl md:text-7xl font-bold font-heading text-center tracking-px-n leading-tight md:max-w-xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="mb-24 md:max-w-6xl mx-auto">
      <div class="flex flex-wrap -m-4">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/3 p-4">
          <div class="flex flex-col px-9 pt-8 pb-9 h-full bg-(--b-background)/90 border-(--b-text)/20 rounded-4xl">
            <div>
              <span class="mb-9 inline-block text-sm text-(--b-accent) font-semibold uppercase tracking-px leading-snug">{{ $item['title'] }}</span>
              <h3 class="mb-1 text-4xl text-(--b-heading) font-bold leading-none">{{ $item['text'] }}</h3>
              <p class="mb-6 text-sm text-(--b-text) font-medium leading-relaxed">{{ $item['extra_text'] }}</p>
              <p class="mb-9 text-(--b-text) font-medium leading-relaxed">{{ $item['extra_text_2'] }}</p>
            </div>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary py-4 px-9 w-full font-semibold border ease-in-out'])
          </div>
        </div>
        @endforeach
        @endif
        <div class="w-full md:w-1/3 p-4">
          <div class="relative flex flex-col px-9 pt-8 pb-9 h-full bg-(--b-background)/90 border-(--b-text)/20 rounded-4xl shadow-2xl">
            <div class="relative z-10">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <span class="mb-9 inline-block text-sm text-(--b-accent) font-semibold uppercase tracking-px leading-snug">{{ $data['subtitle'] }}</span>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mb-1 text-4xl text-(--b-heading) font-bold leading-none">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              @foreach ($data['items_2'] as $item)
              <p class="mb-6 text-sm text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
              @endforeach
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-10 w-full font-semibold ease-in-out'])
            </div>
          </div>
        </div>
        </div>
    </div>
    @if ($elements['note'] && filled($data['note']))
    <p class="mb-4 text-sm text-(--b-text) text-center font-medium leading-relaxed">{{ $data['note'] }}</p>
    @endif
    <div class="flex flex-wrap justify-center">
      @if ($elements['logos'] && filled($data['logos']))
      @foreach ($data['logos'] as $item)
      <div class="w-auto">
        <span>
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </span>
      </div>
      @endforeach
      @endif
      @if ($elements['image'])
      <div class="w-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
      @endif
      </div>
  </div>
</div>
