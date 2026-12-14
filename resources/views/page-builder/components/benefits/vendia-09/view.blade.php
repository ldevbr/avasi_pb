<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md lg:max-w-none mx-auto">
      <div class="flex flex-wrap -mx-4 mb-20 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <h3 class="pb-title max-w-sm text-(--b-heading)">{{ $data['title'] }}</h3>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 px-4">
          <p class="pb-lead lg:ml-auto max-w-md text-(--b-text) mb-0">{{ $data['subtitle'] }}</p>
        </div>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['benefits'] as $item)
        <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
          <div class="max-w-sm">
            <span class="inline-block text-4xl font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent) mb-8">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <h4 class="pb-heading text-(--b-heading) mb-4">{{ $item['title'] }}</h4>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
