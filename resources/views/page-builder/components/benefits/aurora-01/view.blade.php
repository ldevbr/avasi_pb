<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative border-b border-(--b-accent) overflow-hidden">
      <div class="max-w-2xl mx-auto mb-24 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-flex items-center h-6 mb-6 px-2 text-xs uppercase font-medium text-(--b-heading) bg-(--b-surface) rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="flex flex-wrap -mx-4 -mb-16">
        @foreach ($data['benefits'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-16">
          <div class="sm:flex items-start max-w-xs mx-auto sm:mx-0">
            <div class="shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-(--b-heading)/10">
              <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2 11.4V4.6C2 4.26863 2.26863 4 2.6 4H11.0122C11.2128 4 11.4002 4.10026 11.5115 4.26718L13.7781 7.66718C13.9125 7.86872 13.9125 8.13128 13.7781 8.33282L11.5115 11.7328C11.4002 11.8997 11.2128 12 11.0122 12H2.6C2.26863 12 2 11.7314 2 11.4Z" stroke="white" stroke-width="1.5"></path>
              </svg>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-3">
              <h5 class="text-xl font-bold text-(--b-heading) mb-1">{{ $item['title'] }}</h5>
              <p class="text-lg text-(--b-heading)">{{ $item['text'] }}</p>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
