<div class="overflow-x-hidden overflow-x-clip">
  <div class="flex flex-wrap items-center -mx-4">
    <div class="w-full lg:w-2/5 px-4">
      <div class="hidden lg:flex relative">
        @if ($elements['images'] && filled($data['images']))
        @foreach ($data['images'] as $item)
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-1/2 h-96 object-cover clip-path-right-top', 'placeholderClass' => 'w-1/2 h-96 object-cover clip-path-right-top'])
        @endforeach
        @endif
        <div class="hidden lg:block absolute left-1/2 bottom-0 mb-8">
          <svg idth="74" height="56" viewbox="0 0 74 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M43.2468 56V33.1017L63.6688 0H74L60.5455 29.3051L70.9967 29.8983V56H43.2468ZM0 56V33.1017L20.5422 0H30.8734L17.4188 29.3051L27.75 29.8983V56H0Z" fill="white"></path>
          </svg>
        </div>
      </div>
    </div>
    <div class="w-full lg:w-2/5 px-4">
      <div class="max-w-md px-4 lg:px-0 py-10 lg:py-0">
        <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-5 snap-start">
                    <h2 class="mb-8 text-3xl font-medium text-(--b-heading)">{{ $data['title'] }}</h2>
                </div>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <div class="shrink-0 w-full p-5 snap-start">
                    <h2 class="mb-8 text-3xl font-medium text-(--b-heading)">{{ $data['subtitle'] }}</h2>
                </div>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <div class="shrink-0 w-full p-5 snap-start">
                    <h2 class="mb-8 text-3xl font-medium text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                </div>
                @endif
            </div>
        </div>
        <div>
          <div class="flex">
            <span class="h-16 w-16 border-4 border-r-2 border-(--b-accent) hover:border-(--b-accent) text-(--b-accent) hover:text-(--b-accent)">
              <svg class="mx-auto" width="12" height="17" viewbox="0 0 12 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8.75 0.409668L11.25 2.90967L5.75 8.40967L11.25 13.9097L8.75 16.4097L0.75 8.40967L8.75 0.409668Z" fill="currentColor"></path>
              </svg>
            </span>
            <span class="h-16 w-16 border-4 border-l-2 border-(--b-accent) hover:border-(--b-accent) text-(--b-accent) hover:text-(--b-accent)">
              <svg class="mx-auto" width="12" height="17" viewbox="0 0 12 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.25 0.409668L0.75 2.90967L6.25 8.40967L0.75 13.9097L3.25 16.4097L11.25 8.40967L3.25 0.409668Z" fill="currentColor"></path>
              </svg>
            </span>
            @if ($elements['items'] && filled($data['items']))
            <div class="self-center inline-block ml-10">
                @foreach ($data['items'] as $item)
                <div>
                    <p class="text-lg font-semibold text-(--b-heading)">{{ $item['title'] }}</p>
                    <p class="text-sm text-(--b-heading)">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
            @endif
          </div>
        </div>
      </div>
    </div>
    @if ($elements['image'])
    <div class="w-full lg:w-1/5 px-4">
      <div class="bg-(--b-accent) clip-path-left-wide">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'clip-path-left-wide w-full ml-auto -mr-6 h-128 lg:h-96 object-cover', 'placeholderClass' => 'clip-path-left-wide w-full ml-auto -mr-6 h-128 lg:h-96 object-cover'])
      </div>
    </div>
    @endif
  </div>
</div>
