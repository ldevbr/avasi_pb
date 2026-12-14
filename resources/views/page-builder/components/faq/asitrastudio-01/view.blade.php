<div class="overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-4/12 px-4 mb-16 lg:mb-0">
        <div class="max-w-xs">
          <p class="text-xl text-(--b-text)">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="pb-lead">{{ $data['subtitle'] }}</span>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block'])
          </p>
        </div>
      </div>
      <div class="w-full lg:w-8/12 px-4">
        <div class="lg:ml-auto">
          @foreach ($data['questions'] as $item)
          <div class="py-6 px-0 border-t border-(--b-text)/20">
            <div class="flex w-full justify-between items-center overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
              <h5 class="pb-heading text-(--b-heading) snap-start">{{ $item['question'] }}</h5>
              <span class="shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-(--b-heading) hover:text-(--b-background) border border-(--b-text)/20 hover:bg-(--b-heading) rounded-full transition duration-150 snap-start">
                <span class="inline-block transform">
                    <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M9.21094 2.84152L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
              </span>
            </div>
            <div class="duration-500">
                <p class="max-w-3xl mt-6 pr-10">{{ $item['answer'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
