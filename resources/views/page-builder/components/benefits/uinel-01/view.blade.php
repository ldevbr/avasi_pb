<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-16 lg:mb-0">
        <div class="px-12 text-center">
          <div class="max-w-xs px-6 lg:px-0 mx-auto">
            <h3 class="mb-2 text-lg font-heading font-medium text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p>{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-16 lg:mb-0">
        <div class="px-12 text-center">
          <div class="max-w-xs px-6 lg:px-0 mx-auto">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mb-2 text-lg font-heading font-medium text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p>{{ $data['extra_text_2'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-16 md:mb-0">
        <div class="px-12 text-center">
          <div class="max-w-xs px-6 lg:px-0 mx-auto">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h3 class="mb-2 text-lg font-heading font-medium text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p>{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4">
        <div class="px-12 text-center">
          <div class="max-w-xs px-6 lg:px-0 mx-auto">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="mb-2 text-lg font-heading font-medium text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p>{{ $data['extra_text_6'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
