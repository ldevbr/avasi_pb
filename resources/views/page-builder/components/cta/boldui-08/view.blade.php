<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="hidden md:block md:w-1/4 px-4">
        <div class="inline-flex items-center justify-center h-52 w-52">
        </div>
      </div>
      <div class="w-full md:w-2/4 px-4 text-center self-center">
        <div class="max-w-md mx-auto py-20">
            <div class="overflow-hidden">
                <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                    @if ($elements['items'] && filled($data['items']))
                    <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['items'] as $item)
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="pb-heading mb-6 text-(--b-heading) uppercase">{{ $item['title'] }}</h2>
                        <p class="mb-12 text-(--b-text)">{{ $item['text'] }}</p>
                    </div>
                    @endforeach
                    </div>
                    @endif
            </div>
          <div class="flex justify-center">
          </div>
        </div>
      </div>
      <div class="hidden md:block md:w-1/4 px-4 text-right self-end">
        <div class="inline-flex items-center justify-center h-52 w-52">
        </div>
      </div>
    </div>
  </div>
</div>
