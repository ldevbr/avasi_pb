<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block max-w-max mb-6 px-3 py-1.5 text-sm text-(--b-background) uppercase tracking-tight font-semibold bg-(--b-heading) rounded-full relative">
@if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
<img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
<div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
@endif{{ $data['badge'] }}</span>
        @endif
        <h2 class="font-heading text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap -m-1.5">
          @foreach ($data['questions'] as $item)
          <div class="w-full p-1.5">
            <div class="cursor-pointer block p-6 border border-(--b-text)/20 hover:border-(--b-text)/20 rounded-lg transition duration-200">
              <div class="flex flex-wrap items-center justify-between -m-2">
                <div class="w-auto p-2">
                  <h3 class="font-semibold tracking-tight text-(--b-heading)">{{ $item['question'] }}</h3>
                </div>
                <div class="w-auto p-2">
                    <span class="inline-block transform">
                        <svg width="9" height="14" viewbox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M1.5 1.16683L7.33333 7.00016L1.5 12.8335" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </div>
              </div>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="mt-6 tracking-tight">{{ $item['answer'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
