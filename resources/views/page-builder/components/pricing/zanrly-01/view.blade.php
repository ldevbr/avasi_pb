<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="px-8 rounded-3xl">
      <div class="pb-container">
        <div class="flex flex-wrap -m-4 mb-14">
          <div class="w-full md:w-1/2 p-4">
            <div class="pb-card py-16 px-8 text-center h-full bg-(--b-surface)">
              <div class="flex flex-col justify-between h-full">
                <div class="flex-initial mb-10">
                  @if ($elements['badge'] && filled($data['badge']))
                  <span class="pb-eyebrow inline-block mb-6 text-(--b-accent)">{{ $data['badge'] }}</span>
                  @endif
                  <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
                  @if ($elements['subtitle'] && filled($data['subtitle']))
                  <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
                  @endif
                </div>
                <div class="flex-initial">
                  <div class="flex flex-wrap justify-center -m-2">
                    <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full'])</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="w-full md:w-1/2 p-4">
            <div class="pb-card py-16 px-8 text-center h-full bg-(--b-surface)">
              <div class="flex flex-col justify-between h-full">
                <div class="flex-initial mb-10">
                  @if ($elements['note'] && filled($data['note']))
                  <span class="text-sm inline-block mb-6 text-(--b-accent) uppercase">{{ $data['note'] }}</span>
                  @endif
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <h2 class="text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                  @endif
                  @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                  <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                  @endif
                </div>
                @if ($elements['secondary_button'])
                <div class="flex-initial">
                  <div class="flex flex-wrap justify-center -m-2">
                    <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full'])</div>
                  </div>
                </div>
                @endif
              </div>
            </div>
          </div>
        </div>
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <p class="text-(--b-heading) text-center max-w-4xl mx-auto">{{ $data['extra_text_3'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
