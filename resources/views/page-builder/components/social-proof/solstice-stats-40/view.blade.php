<div class="overflow-x-clip">
  <div class="border-t border-b border-(--b-button-text)/20">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 p-4">
          <div class="lg:pr-12 pb-6 lg:pb-0 border-b lg:border-b-0 lg:border-r border-(--b-button-text)/20">
            <h2 class="text-(--b-button-text) text-center text-6xl font-bold font-heading mb-2">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-button-text) text-center font-medium">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/3 p-4">
          <div class="lg:pr-12 pb-6 lg:pb-0 border-b lg:border-b-0 lg:border-r border-(--b-button-text)/20">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="text-(--b-button-text) text-center text-6xl font-bold font-heading mb-2">{{ $data['extra_text'] }}</h2>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-(--b-button-text) text-center font-medium">{{ $data['extra_text_2'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/3 p-4">
          <div class="lg:pl-12">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h2 class="text-(--b-button-text) text-center text-6xl font-bold font-heading mb-2">{{ $data['extra_text_3'] }}</h2>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="text-(--b-button-text) text-center font-medium">{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
