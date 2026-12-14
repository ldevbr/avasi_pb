<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-3xl mx-auto mb-10 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-4 mb-6 max-w-2xl mx-auto text-(--b-accent)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @foreach ($data['plans'] as $item)
    <div class="bg-(--b-accent) mb-8 lg:mb-2">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-2/3 px-4 mb-4 lg:mb-0">
          <div class="pt-6 md:pt-16 px-4 md:px-16">
            <div class="max-w-md lg:pr-8">
              <h2 class="pb-heading mb-4 text-(--b-button-text)">{{ $item['name'] }}</h2>
              <p class="mb-5 text-(--b-button-text)">{{ $item['text'] }}</p>
              <ul class="flex flex-wrap text-left text-base lg:text-lg">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="w-full lg:w-1/2 mb-4 flex items-center overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
                  <svg class="shrink-0 text-(--b-button-text) h-5 w-5 mr-4 snap-start" viewbox="0 0 20 15" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.775 10.9984L17.975 0L20 1.98854L6.775 15L0 8.37152L2.05 6.35843L6.775 10.9984Z"></path>
                  </svg>
                  <p class="text-sm text-(--b-button-text) font-semibold snap-start">{{ $line }}</p>
                </li>
                @endforeach
                </ul>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="py-10 px-4 lg:px-10 text-center bg-(--b-accent)">
            <h3 class="uppercase text-(--b-button-text)">{{ $item['extra_text'] }}</h3>
            <p class="mb-6 text-(--b-button-text)">{{ $item['extra_text_2'] }}</p>
            <div class="flex justify-center mb-6">
              <span class="pb-price self-end inline-block text-(--b-button-text)">{{ $item['price'] }}</span>
              <p class="self-start text-3xl font-semibold font-heading text-(--b-button-text)">{{ $loop->iteration }}</p>
            </div>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn mb-6'])
            <p class="text-(--b-button-text)">{{ $item['extra_text_3'] }}</p>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
