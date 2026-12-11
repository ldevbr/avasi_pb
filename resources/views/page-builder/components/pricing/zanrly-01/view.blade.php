<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap -m-4 mb-14">
          <div class="w-full md:w-1/2 p-4">
            <div class="py-16 px-8 text-center h-full bg-(--b-surface) rounded-3xl">
              <div class="flex flex-col justify-between h-full">
                <div class="flex-initial mb-10">
                  @if ($elements['badge'] && filled($data['badge']))
                  <span class="inline-block mb-6 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
                  @endif
                  <h2 class="font-heading text-5xl md:text-7xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
                  @if ($elements['subtitle'] && filled($data['subtitle']))
                  <p class="text-xl text-(--b-text) font-bold">{{ $data['subtitle'] }}</p>
                  @endif
                </div>
                <div class="flex-initial">
                  <div class="flex flex-wrap justify-center -m-2">
                    <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block w-full px-8 py-3.5 text-lg text-center font-bold'])</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="w-full md:w-1/2 p-4">
            <div class="py-16 px-8 text-center h-full bg-(--b-surface) rounded-3xl">
              <div class="flex flex-col justify-between h-full">
                <div class="flex-initial mb-10">
                  @if ($elements['note'] && filled($data['note']))
                  <span class="inline-block mb-6 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['note'] }}</span>
                  @endif
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <h2 class="font-heading text-5xl md:text-7xl text-(--b-heading) font-black tracking-tight">{{ $data['extra_text'] }}</h2>
                  @endif
                  @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                  <p class="text-xl text-(--b-text) font-bold">{{ $data['extra_text_2'] }}</p>
                  @endif
                </div>
                @if ($elements['secondary_button'])
                <div class="flex-initial">
                  <div class="flex flex-wrap justify-center -m-2">
                    <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block w-full px-8 py-3.5 text-lg text-center font-bold'])</div>
                  </div>
                </div>
                @endif
              </div>
            </div>
          </div>
        </div>
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <p class="text-2xl text-(--b-heading) font-bold text-center max-w-4xl mx-auto">{{ $data['extra_text_3'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
