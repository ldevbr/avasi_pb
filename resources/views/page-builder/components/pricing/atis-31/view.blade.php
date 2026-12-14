<div class="overflow-x-clip">
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-heading)/10">
    <div class="pb-container">
      <div class="mb-16 w-full flex flex-wrap items-center">
        <div class="w-full lg:w-1/2">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mb-2 text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2">
          <p class="pb-lead max-w-xs lg:mx-auto text-(--b-heading)">{{ $data['subtitle'] }}</p>
        </div>
        @endif
      </div>
      <div class="flex flex-wrap">
        @foreach ($data['plans'] as $item)
        <div class="pb-card mb-8 w-full p-8 flex flex-wrap items-center bg-(--b-heading) shadow-sm text-(--b-background)">
          <div class="w-full lg:w-1/5 px-3 self-start">
            <h3 class="pb-heading mb-4 text-(--b-background)">{{ $item['name'] }}</h3>
          </div>
          <div class="w-full lg:w-2/5 px-3">
            <ul class="mb-4 text-(--b-background)">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="mb-4 flex">
                <svg class="mr-2 w-5 h-5 text-(--b-background)" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ $line }}</span>
              </li>
              @endforeach
              </ul>
          </div>
          <div class="w-full lg:w-1/5 px-3 lg:text-center">
            <span>{{ $item['text'] }}</span>
          </div>
          <div class="w-full lg:w-1/5 px-3">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn mt-4 lg:mt-0'])</div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
