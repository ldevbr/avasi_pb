<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap -m-8">
          <div class="w-full md:w-1/2 p-8">
            <div class="py-9 md:max-w-md">
              @if ($elements['badge'] && filled($data['badge']))
              <span class="inline-block mb-5 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
              @endif
              <h2 class="font-heading mb-4 text-4xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="mb-8 text-(--b-text) font-bold">{{ $data['subtitle'] }}</p>
              @endif
              @if ($elements['items'] && filled($data['items']))
              <div class="flex flex-wrap -m-2">
                @foreach ($data['items'] as $item)
                <div class="w-auto p-2">
                  <div class="flex flex-wrap px-3 py-2 bg-(--b-surface) rounded-full">
                    <div class="w-auto mr-2 pt-1">
                      <svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.095 1H3.905C2.085 1 1 2.085 1 3.905V8.09C1 9.915 2.085 11 3.905 11H8.09C9.91 11 10.995 9.915 10.995 8.095V3.905C11 2.085 9.915 1 8.095 1ZM8.39 4.85L5.555 7.685C5.485 7.755 5.39 7.795 5.29 7.795C5.19 7.795 5.095 7.755 5.025 7.685L3.61 6.27C3.465 6.125 3.465 5.885 3.61 5.74C3.755 5.595 3.995 5.595 4.14 5.74L5.29 6.89L7.86 4.32C8.005 4.175 8.245 4.175 8.39 4.32C8.535 4.465 8.535 4.7 8.39 4.85Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div class="flex-1">
                      <p class="text-sm text-(--b-heading) font-bold">{{ $item['text'] }}</p>
                    </div>
                  </div>
                </div>
                @endforeach
                </div>
              @endif
            </div>
          </div>
          <div class="w-full md:w-1/2 p-8">
            <div class="py-24 px-8 text-center h-full bg-(--b-surface) rounded-3xl">
              <div class="flex flex-col justify-between h-full">
                <div class="flex-initial mb-10">
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <span class="inline-block mb-3.5 text-(--b-heading) font-black uppercase">{{ $data['extra_text'] }}</span>
                  @endif
                  @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                  <h2 class="font-heading mb-4 text-5xl md:text-7xl text-(--b-accent) font-black tracking-tight">{{ $data['extra_text_2'] }}</h2>
                  @endif
                  @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                  <p class="text-(--b-text) font-bold">{{ $data['extra_text_3'] }}</p>
                  @endif
                </div>
                <div class="flex-initial">
                  <div class="flex flex-wrap justify-center -m-2">
                    <div class="w-full p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block md:max-w-xs mx-auto w-full px-8 py-3.5 text-lg text-center font-bold'])</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
