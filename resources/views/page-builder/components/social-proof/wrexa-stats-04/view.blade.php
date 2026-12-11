<div class="relative overflow-hidden overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full xl:w-1/3 px-4 mb-16 xl:mb-0">
          <div class="max-w-sm mx-auto px-12 py-24 bg-(--b-background)">
            <div class="sm:flex items-end mb-8">
              <h3 class="font-heading text-4xl -mb-2 text-(--b-heading)">{{ $data['title'] }}</h3>
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h5 class="font-heading text-2xl mb-12 text-(--b-heading)">{{ $data['subtitle'] }}</h5>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-heading) font-light">{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full xl:w-1/3 px-4 mb-16 xl:mb-0 xl:mt-24">
          <div class="max-w-sm mx-auto px-12 py-24 bg-(--b-background)">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="sm:flex items-end mb-8">
              <h3 class="font-heading text-4xl text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
            </div>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h5 class="font-heading text-2xl mb-12 text-(--b-heading)">{{ $data['extra_text_3'] }}</h5>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="text-(--b-heading) font-light">{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full xl:w-1/3 px-4">
          <div class="max-w-sm mx-auto px-12 py-24 bg-(--b-background)">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <div class="sm:flex items-end mb-8">
              <h3 class="font-heading text-4xl text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
            </div>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <h5 class="font-heading text-2xl mb-12 text-(--b-heading)">{{ $data['extra_text_6'] }}</h5>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <p class="text-(--b-heading) font-light">{{ $data['extra_text_7'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
