<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-11">
      <div class="relative w-full md:w-1/3 p-11">
        <div class="text-center">
          <h3 class="pb-title mb-1.5 text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="relative w-full md:w-1/3 p-11">
        <div class="text-center">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-1.5 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3 p-11">
        <div class="text-center">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="mb-1.5 text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
