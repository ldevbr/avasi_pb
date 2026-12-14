<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-center mb-20">
      <span class="font-heading text-xl">04</span>
      <div class="mx-4 rounded-full bg-(--b-heading) h-1 w-1 text-(--b-background)"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span>{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <div class="flex flex-wrap items-center justify-center mb-20">
      <span class="inline-block px-4">
        <svg width="11" height="20" viewbox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 18L1 10L9 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </span>
        <div class="w-full md:w-5/6 xl:w-2/3 mx-auto text-center order-first md:order-none mb-20 md:mb-0">
            <div class="overflow-hidden">
              <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['questions'] as $item)
                <div class="shrink-0 w-full snap-start">
                    <div class="max-w-max mx-auto border-b border-(--b-text)/20 mb-20">
                      <h4 class="pb-heading text-center text-(--b-heading)">{{ $item['question'] }}</h4>
                    </div>
                    <p>{{ $item['answer'] }}</p>
                </div>
                @endforeach
                </div>
            </div>
        </div>
        <span class="inline-block px-4">
        <svg width="12" height="20" viewbox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M2 2L11 10L2 18" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </span>
    </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto'])</div>
  </div>
</div>
