<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="hidden md:block md:w-1/4 px-4">
        <div class="inline-flex items-center justify-center h-52 w-52">
        </div>
      </div>
      <div class="w-full md:w-2/4 px-4 text-center self-center">
        <div class="max-w-md mx-auto py-20">
            <div class="overflow-hidden">
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="mb-12 text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h2 class="mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text'] }}</h2>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="mb-12 text-lg text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h2 class="mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text_3'] }}</h2>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <p class="mb-12 text-lg text-(--b-text)">{{ $data['extra_text_4'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h2 class="mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text_5'] }}</h2>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <p class="mb-12 text-lg text-(--b-text)">{{ $data['extra_text_6'] }}</p>
                        @endif
                    </div>
                </div>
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
