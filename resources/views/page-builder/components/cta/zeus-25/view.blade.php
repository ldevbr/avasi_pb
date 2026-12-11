<div class="overflow-x-clip">
  <div class="relative">
    <div class="relative px-4 text-center">
      <div class="md:w-2/12 px-4">
      </div>
      <div class="relative w-full lg:w-9/12 mx-auto">
        <div class="max-w-4xl mx-auto mb-10 lg:mb-20">
          <h2 class="mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-3xl mx-auto mb-6 lg:mb-12 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-2 mr-4 py-4 px-14 text-sm font-medium leading-normal'])
        </div>
        <div class="max-w-max mx-auto flex items-center py-1 bg-(--b-surface) rounded-sm">
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary px-6 md:px-10 lg:px-20 py-3 text-sm'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'px-6 md:px-10 lg:px-20 py-3 text-sm text-(--b-text) rounded-sm'])
          @endif
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'px-6 md:px-10 lg:px-20 py-3 text-sm text-(--b-text) rounded-sm'])
          @endif
        </div>
      </div>
      <div class="md:w-2/12 px-4">
      </div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="lg:absolute inset-x-0 mt-12 lg:mt-16 max-w-6xl px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/3 px-4 mb-4 md:mb-0">
          <div class="p-8 bg-(--b-background) shadow-md rounded-lg">
            <span class="flex items-center justify-center mb-12 w-16 h-16 rounded-full bg-(--b-accent)">
              <svg width="18" height="20" viewbox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7379 0.761809H5.08493C3.00493 0.753809 1.29993 2.41181 1.25093 4.49081V15.2038C1.20493 17.3168 2.87993 19.0678 4.99293 19.1148C5.02393 19.1148 5.05393 19.1158 5.08493 19.1148H13.0739C15.1679 19.0298 16.8179 17.2998 16.8029 15.2038V6.03781L11.7379 0.761809Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M11.4756 0.75V3.659C11.4756 5.079 12.6236 6.23 14.0436 6.234H16.7986" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M11.2887 13.3585H5.88867" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M9.2437 9.60599H5.8877" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <h3 class="mb-6 text-2xl font-semibold font-heading text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="mb-8 text-(--b-text)">{{ $item['text'] }}</p>
            <span class="ml-auto flex items-center justify-center w-14 h-14 rounded-full bg-(--b-surface) hover:bg-(--b-surface) text-(--b-text)">
              <svg width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.7 6.7487L0.75 6.7487" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.7002 11.7497L17.6372 6.7487L9.7002 1.7477V11.7497Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </div>
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
