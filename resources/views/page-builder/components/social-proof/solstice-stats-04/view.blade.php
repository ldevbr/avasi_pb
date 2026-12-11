<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 p-4">
        <div class="bg-(--b-accent) rounded-2xl py-6 px-4">
          <h2 class="text-(--b-button-text) text-5xl lg:text-6xl font-bold font-heading text-center mb-4">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-button-text) font-medium text-center">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 p-4">
        <div class="bg-(--b-accent) rounded-2xl py-6 px-4">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h2 class="text-(--b-button-text) text-5xl lg:text-6xl font-bold font-heading text-center mb-4">{{ $data['extra_text'] }}</h2>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-(--b-button-text) font-medium text-center">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 p-4">
        <div class="bg-(--b-accent) rounded-2xl py-6 px-4">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="text-(--b-button-text) text-5xl lg:text-6xl font-bold font-heading text-center mb-4">{{ $data['extra_text_3'] }}</h2>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-(--b-button-text) font-medium text-center">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
