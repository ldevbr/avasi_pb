<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="px-8 md:px-12 lg:px-16 pt-14 pb-12 sm:pb-16 mb-6 bg-(--b-background) rounded-3xl">
      <h3 class="mb-3 font-heading font-medium text-(--b-accent)">{{ $data['title'] }}</h3>
      <div class="flex items-center mb-4">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="text-3xl font-heading font-medium">{{ $data['subtitle'] }}</span>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span class="inline-block px-2 py-1 ml-4 text-(--b-accent) leading-4 font-bold bg-(--b-accent)/70 rounded-full">{{ $data['extra_text'] }}</span>
        @endif
      </div>
      <div class="relative w-full h-1 mb-3 bg-(--b-accent)/10 rounded-full">
      </div>
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <span class="text-sm text-(--b-text) font-heading">{{ $data['extra_text_2'] }}</span>
      @endif
    </div>
    <div class="px-8 md:px-12 lg:px-16 pt-14 pb-12 sm:pb-16 bg-(--b-background) rounded-3xl">
      @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
      <h3 class="mb-3 font-heading font-medium text-(--b-accent)">{{ $data['extra_text_3'] }}</h3>
      @endif
      <div class="flex items-center mb-10">
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <span class="text-3xl font-heading font-medium">{{ $data['extra_text_4'] }}</span>
        @endif
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <span class="inline-block px-2 py-1 ml-4 text-(--b-accent) leading-4 font-bold bg-(--b-accent)/70 rounded-full">{{ $data['extra_text_5'] }}</span>
        @endif
      </div>
      <div class="chart"></div>
    </div>
  </div>
</div>
