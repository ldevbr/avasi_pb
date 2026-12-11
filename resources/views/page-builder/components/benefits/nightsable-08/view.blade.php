<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
    </div>
    <div class="relative mb-10 py-20 px-16 bg-gradient-radial-dark overflow-hidden border border-(--b-text)/30 rounded-4xl">
      <div class="max-w-6xl mx-auto">
        <div class="relative z-10 flex flex-wrap items-center -m-8">
          <div class="w-full md:w-1/2 p-8">
            <div class="max-w-md mx-auto text-center">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h2 class="mb-6 text-7xl text-(--b-heading) tracking-tighter-xl">{{ $data['subtitle'] }}</h2>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-(--b-heading)/60">{{ $data['extra_text'] }}</p>
              @endif
            </div>
          </div>
          @if ($elements['image'])
          <div class="w-full md:w-1/2 p-8">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto md:mr-0 w-full', 'placeholderClass' => 'mx-auto md:mr-0 w-full aspect-[4/3]'])
          </div>
          @endif
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -m-5">
      <div class="w-full md:w-1/2 p-5">
        <div class="relative px-16 pt-14 pb-16 h-full bg-gradient-radial-dark overflow-hidden border border-(--b-text)/30 rounded-4xl">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mb-14 w-full', 'placeholderClass' => 'mb-14 w-full aspect-[4/3]'])
          @endif
          <div class="relative z-10 max-w-sm text-center mx-auto">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h2 class="mb-6 text-7xl text-(--b-heading) tracking-tighter">{{ $data['extra_text_2'] }}</h2>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="text-(--b-heading)/60">{{ $data['extra_text_3'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-5">
        <div class="relative px-16 pt-14 pb-16 h-full bg-gradient-radial-dark overflow-hidden border border-(--b-text)/30 rounded-4xl">
          @if ($elements['logos'] && filled($data['logos']))
          <div class="mb-14 max-w-sm mx-auto">
            <div class="flex flex-wrap justify-center">
              @foreach ($data['logos'] as $item)
              <div class="w-auto p-2">
                <div class="flex items-center justify-center w-24 h-24 bg-gradient-radial-dark border border-(--b-text)/30 rounded-4xl">
                  @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
                </div>
              </div>
              @endforeach
              </div>
          </div>
          @endif
          <div class="relative z-10 max-w-sm text-center mx-auto">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h2 class="mb-6 text-7xl text-(--b-heading) tracking-tighter">{{ $data['extra_text_4'] }}</h2>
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
