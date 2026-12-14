<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md lg:max-w-none mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="max-w-md">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <h3 class="pb-title text-(--b-heading) mt-5 mb-6">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          @foreach ($data['benefits'] as $item)
          <div class="max-w-xs mb-20">
            <div class="relative w-16 h-16 mb-9">
              <div class="relative inline-flex w-full h-full items-center justify-center bg-linear-to-br from-(--b-accent) via-(--b-accent) to-(--b-accent)">
                <span class="text-4xl font-bold">{{ $loop->iteration }}</span>
              </div>
            </div>
            <h4 class="pb-heading text-(--b-heading) mb-4">{{ $item['title'] }}</h4>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
