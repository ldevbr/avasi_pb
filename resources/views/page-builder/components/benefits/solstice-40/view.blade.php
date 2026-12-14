<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="pb-eyebrow text-(--b-accent) text-center mb-4">{{ $data['badge'] }}</p>
    @endif
    <h1 class="pb-title text-center text-(--b-heading) mb-24">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-col h-full">
          <div class="pb-4">
            <div class="pb-card w-14 h-14 flex items-center justify-center bg-(--b-heading)/10 ml-4">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                <path d="M10.9998 2.66669V29.3334H10.4132C5.55984 29.3334 2.6665 26.44 2.6665 21.5867V10.4134C2.6665 5.56002 5.55984 2.66669 10.4132 2.66669H10.9998Z" fill="white"></path>
                <path d="M28.8333 10.4134V14.5H13.5V3.16669H21.5867C23.9139 3.16669 25.7113 3.85845 26.9264 5.07357C28.1416 6.2887 28.8333 8.08612 28.8333 10.4134Z" fill="white" stroke="white"></path>
                <path d="M29.3333 17V21.5867C29.3333 26.44 26.44 29.3333 21.5867 29.3333H13V17H29.3333Z" fill="white"></path>
              </svg>
            </div>
          </div>
          <div class="relative pl-4 pb-12 border-l border-dashed border-(--b-accent)/50 flex-1">
            <h2 class="pb-heading text-(--b-heading) mb-4">{{ $item['title'] }}</h2>
            <p class="text-(--b-accent)">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
