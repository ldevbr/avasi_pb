<div class="overflow-x-clip">
  <div class="font-medium">
    <div class="pb-container">
      <h2 class="pb-title mb-12 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) mb-20 text-center">{{ $data['subtitle'] }}</p>
      @endif
      <div class="pb-container md:grid md:grid-cols-2 md:gap-x-16 gap-8">
        @foreach ($data['plans'] as $item)
        <div class="pb-card p-8 md:p-14 mb-8 md:mb-0 shadow-2xl bg-(--b-background)">
          <div class="flex flex-wrap items-center justify-between -mb-4">
            <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['name'] }}</h3>
            <div class="pb-price mb-4 pl-4 flex items-center">{{ $item['price'] }}</div>
          </div>
          <p class="text-(--b-text) mt-6 mb-10">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn md:mr-auto w-full md:max-w-max'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
