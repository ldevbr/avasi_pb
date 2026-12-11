<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div>
      <div class="max-w-2xl mx-auto mb-24 text-center">
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
        @foreach ($data['benefits'] as $item)
        <p class="text-(--b-heading)">{{ $item['title'] }}</p>
        @endforeach
        </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-wrap -mx-4 -mb-16">
        @foreach ($data['items'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-16">
          <div class="max-w-xs lg:px-4 mx-auto text-center">
            <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-full bg-(--b-heading)/10">
              <svg width="33" height="32" viewbox="0 0 33 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.33301 23.4V8.6C4.33301 8.26863 4.60164 8 4.93301 8H22.6786C22.8792 8 23.0665 8.10026 23.1778 8.26718L28.1111 15.6672C28.2455 15.8687 28.2455 16.1313 28.1111 16.3328L23.1778 23.7328C23.0665 23.8997 22.8792 24 22.6786 24H4.93301C4.60164 24 4.33301 23.7314 4.33301 23.4Z" stroke="white" stroke-width="1.5"></path>
              </svg>
            </div>
            <div class="mt-3">
              <h5 class="text-xl font-bold text-(--b-heading) mb-1">{{ $item['title'] }}</h5>
              <p class="text-lg text-(--b-heading)">{{ $item['text'] }}</p>
            </div>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
