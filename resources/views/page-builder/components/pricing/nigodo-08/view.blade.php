<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h1 class="pb-title mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-16">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full xl:w-1/3 px-4 mb-12 xl:mb-0">
        <div class="pb-card max-w-md mx-auto px-6 py-12 md:p-12 bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          <div class="text-center mb-12">
            <span class="pb-heading block text-(--b-accent)">{{ $item['name'] }}</span>
            <h2 class="mb-6 text-(--b-heading)">{{ $item['text'] }}</h2>
            <div class="pb-price flex justify-center items-start mb-2">{{ $item['price'] }}</div>
            <p>{{ $item['period'] }}</p>
          </div>
          <div class="flex mb-4 items-start">
            <span>{{ $item['extra_text'] }}</span>
          </div>
          <div class="flex mb-4 items-start">
            <span>{{ $item['extra_text_2'] }}</span>
          </div>
          <div class="flex mb-8 items-start">
            <span>{{ $item['extra_text_3'] }}</span>
          </div>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn w-full shadow-sm'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
