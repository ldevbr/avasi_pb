<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 md:max-w-xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="pb-card relative mb-10 py-20 px-16 overflow-hidden border border-(--b-text)/30">
      <div class="pb-container">
        <div class="relative z-10 flex flex-wrap items-center -m-8">
          <div class="w-full md:w-1/2 p-8">
            <div class="max-w-md mx-auto text-center">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h2 class="pb-lead mb-6 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-(--b-heading)/60">{{ $data['extra_text'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['image'])
          <div class="w-full md:w-1/2 p-8">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto md:mr-0 w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          @endif
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -m-5">
      <div class="w-full md:w-1/2 p-5">
        <div class="pb-card relative px-16 pt-14 pb-16 h-full overflow-hidden border border-(--b-text)/30">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'mb-14 w-full aspect-[4/3] max-h-[40rem]'])
          @endif
          <div class="relative z-10 max-w-sm text-center mx-auto">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h2 class="mb-6 text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="text-(--b-heading)/60">{{ $data['extra_text_3'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-5">
        <div class="pb-card relative px-16 pt-14 pb-16 h-full overflow-hidden border border-(--b-text)/30">
          @if ($elements['logos'] && filled($data['logos']))
          <div class="mb-14 max-w-sm mx-auto">
            <div class="flex flex-wrap justify-center">
              @foreach ($data['logos'] as $item)
              <div class="w-auto p-2">
                <div class="pb-card flex items-center justify-center w-24 h-24 border border-(--b-text)/30">
                  @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
                </div>
              </div>
              @endforeach
              </div>
          </div>
          @endif
          <div class="relative z-10 max-w-sm text-center mx-auto">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h2 class="mb-6 text-(--b-heading)">{{ $data['extra_text_4'] }}</h2>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <p class="text-(--b-heading)/60">{{ $data['extra_text_5'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
