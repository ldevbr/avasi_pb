<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -m-6">
      @if ($elements['image'])
      <div class="w-full lg:w-7/12 p-8 lg:p-16">
        <div class="rounded-2xl">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative top-3 w-full transform hover:scale-105 transition ease-in-out duration-500 aspect-[4/3] max-h-[40rem]'])</div>
      </div>
      @endif
      <div class="w-full lg:w-5/12 p-8 lg:p-16">
        <div class="lg:max-w-md">
          <h2 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
          @foreach ($data['benefits'] as $item)
          <div class="block pb-6">
            <div class="mb-6 h-px"></div>
            <div class="flex flex-wrap items-center justify-between">
              <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
              <div>
                <div>
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.25 6.75L9 12L3.75 6.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                <div>
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.75 11.25L9 6L14.25 11.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </div>
            <div class="duration-500">
              <p class="mt-5 text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          <div class="block pb-6">
            <div class="mb-6 h-px"></div>
            <div class="flex flex-wrap items-center justify-between">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h3 class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</h3>
              @endif
              <div>
                <div>
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.25 6.75L9 12L3.75 6.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                <div>
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.75 11.25L9 6L14.25 11.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="duration-500">
              <p class="mt-5 text-(--b-text)">{{ $data['extra_text'] }}</p>
            </div>
            @endif
            <div class="mt-6 h-px"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
