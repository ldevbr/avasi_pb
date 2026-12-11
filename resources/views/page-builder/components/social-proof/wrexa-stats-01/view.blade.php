<div class="relative overflow-hidden overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap justify-center -mx-4">
        <div class="w-full lg:w-1/3 3xl:w-auto px-4 mb-16 lg:mb-0">
          <div class="max-w-xs px-12 mx-auto">
            <h3 class="font-heading text-4xl text-(--b-heading) mb-2">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h5 class="font-heading text-xl text-(--b-heading) mb-10">{{ $data['subtitle'] }}</h5>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/3 3xl:w-auto px-4 mb-16 lg:mb-0">
          <div class="max-w-xs px-12 mx-auto">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h3 class="font-heading text-4xl text-(--b-heading) mb-2">{{ $data['extra_text_2'] }}</h3>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h5 class="font-heading text-xl text-(--b-heading) mb-10">{{ $data['extra_text_3'] }}</h5>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="text-(--b-text)">{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/3 3xl:w-auto px-4">
          <div class="max-w-xs px-12 mx-auto">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="font-heading text-4xl text-(--b-heading) mb-2">{{ $data['extra_text_5'] }}</h3>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <h5 class="font-heading text-xl text-(--b-heading) mb-10">{{ $data['extra_text_6'] }}</h5>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <p class="text-(--b-text)">{{ $data['extra_text_7'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
