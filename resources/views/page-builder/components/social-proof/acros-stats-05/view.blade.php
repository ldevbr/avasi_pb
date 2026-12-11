<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-start -mx-4">
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12 lg:mb-0">
        <div class="max-w-xxs">
          <h4 class="font-heading text-3xl sm:text-4xl mb-4 text-(--b-heading)">{{ $data['title'] }}</h4>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="leading-7">{{ $data['subtitle'] }}</span>
          @endif
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12 lg:mb-0">
        <div class="max-w-xxs">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h4 class="font-heading text-3xl sm:text-4xl mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h4>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="leading-7">{{ $data['extra_text_2'] }}</span>
          @endif
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12 sm:mb-0">
        <div class="max-w-xxs">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h4 class="font-heading text-3xl sm:text-4xl mb-4 text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <span class="text-sm">{{ $data['extra_text_4'] }}</span>
          @endif
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4">
        <div class="max-w-xxs">
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h4 class="font-heading text-3xl sm:text-4xl mb-4 text-(--b-heading)">{{ $data['extra_text_5'] }}</h4>
          @endif
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <span class="text-sm">{{ $data['extra_text_6'] }}</span>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
