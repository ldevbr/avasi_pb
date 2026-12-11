<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-2">
      <div class="w-full md:w-1/2 px-2 mb-24">
        <div class="flex flex-wrap items-start max-w-sm">
          <div class="w-full md:w-1/5 mb-4 md:mb-0">
          </div>
          <div class="w-full md:w-4/5 md:pl-6">
            <h3 class="mb-8 text-4xl lg:text-6xl font-heading font-medium text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-6 text-base md:text-lg font-heading font-medium">{{ $data['subtitle'] }}</p>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p>{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-2 mb-24">
        <div class="flex flex-wrap items-start max-w-sm">
          <div class="w-full md:w-1/5 mb-4 md:mb-0">
          </div>
          <div class="w-full md:w-4/5 md:pl-6">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h3 class="mb-8 text-4xl lg:text-6xl font-heading font-medium text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="mb-6 text-base md:text-lg font-heading font-medium">{{ $data['extra_text_3'] }}</p>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p>{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4 mb-24 lg:mb-0">
        <div class="flex flex-wrap items-start max-w-sm">
          <div class="w-full md:w-1/5 mb-4 md:mb-0">
          </div>
          <div class="w-full md:w-4/5 md:pl-6">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="mb-8 text-4xl lg:text-6xl font-heading font-medium text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p class="mb-6 text-base md:text-lg font-heading font-medium">{{ $data['extra_text_6'] }}</p>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <p>{{ $data['extra_text_7'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="flex flex-wrap items-start max-w-sm">
          <div class="w-full md:w-1/5 mb-4 md:mb-0">
          </div>
          <div class="w-full md:w-4/5 md:pl-6">
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <h3 class="mb-8 text-4xl lg:text-6xl font-heading font-medium text-(--b-heading)">{{ $data['extra_text_8'] }}</h3>
            @endif
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <p class="mb-6 text-base md:text-lg font-heading font-medium">{{ $data['extra_text_9'] }}</p>
            @endif
            @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
            <p>{{ $data['extra_text_10'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
