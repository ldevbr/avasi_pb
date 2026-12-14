<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        <div class="inline-flex items-center">
          <div class="shrink-0 inline-flex w-16 h-16 mr-5 items-center justify-center rounded-full border border-(--b-text)/20">
            <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.3333 9.33337H28M28 9.33337V20M28 9.33337L17.3333 20L12 14.6667L4 22.6667" stroke="url(#paint0_linear_2278_1052)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <defs><lineargradient x1="4" y1="9.33337" x2="25.7842" y2="25.6288" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
            </svg>
          </div>
          <div>
            <h4 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h4>
            <span class="text-(--b-text)">{{ $item['text'] }}</span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
