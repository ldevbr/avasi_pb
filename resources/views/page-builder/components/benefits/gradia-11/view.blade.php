<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      @if ($elements['image'])
      <div class="w-full lg:w-7/12 p-8 lg:p-16">
        <div class="bg-gradient-violet2 rounded-2xl">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative top-3 w-full transform hover:scale-105 transition ease-in-out duration-500', 'placeholderClass' => 'relative top-3 w-full transform hover:scale-105 transition ease-in-out duration-500 aspect-[4/3]'])</div>
      </div>
      @endif
      <div class="w-full lg:w-5/12 p-8 lg:p-16">
        <div class="lg:max-w-md">
          <h2 class="mb-10 font-heading font-bold text-4xl sm:text-5xl text-(--b-heading)">{{ $data['title'] }}</h2>
          <span class="block pb-6">
            <div class="mb-6 bg-gradient-cyan h-px"></div>
            <div class="flex flex-wrap items-center justify-between">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h3 class="font-heading font-bold text-lg text-(--b-heading)">{{ $data['subtitle'] }}</h3>
              @endif
              <div>
                <div>
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.25 6.75L9 12L3.75 6.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                <div class="hidden">
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.75 11.25L9 6L14.25 11.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="visibility-item overflow-hidden h-0 duration-500">
              <p class="mt-5 text-base text-(--b-text)">{{ $data['extra_text'] }}</p>
            </div>
            @endif
          </span>
          <span class="block pb-6">
            <div class="mb-6 bg-gradient-cyan h-px"></div>
            <div class="flex flex-wrap items-center justify-between">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h3 class="font-heading font-bold text-lg text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
              @endif
              <div>
                <div>
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.25 6.75L9 12L3.75 6.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                <div class="hidden">
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.75 11.25L9 6L14.25 11.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </div>
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <div class="visibility-item overflow-hidden h-0 duration-500">
              <p class="mt-5 text-base text-(--b-text)">{{ $data['extra_text_3'] }}</p>
            </div>
            @endif
          </span>
          <span class="block pb-6">
            <div class="mb-6 bg-gradient-cyan h-px"></div>
            <div class="flex flex-wrap items-center justify-between">
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <h3 class="font-heading font-bold text-lg text-(--b-heading)">{{ $data['extra_text_4'] }}</h3>
              @endif
              <div>
                <div>
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.25 6.75L9 12L3.75 6.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                <div class="hidden">
                  <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.75 11.25L9 6L14.25 11.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </div>
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <div class="visibility-item overflow-hidden h-0 duration-500">
              <p class="mt-5 text-base text-(--b-text)">{{ $data['extra_text_5'] }}</p>
            </div>
            @endif
            <div class="mt-6 bg-gradient-cyan h-px"></div>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
