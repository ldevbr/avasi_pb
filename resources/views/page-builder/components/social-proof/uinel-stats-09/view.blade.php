<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-3">
      <div class="w-full md:w-1/2 px-3 mb-6">
        <div class="pt-12 pb-20 px-8 md:px-12 lg:px-16 bg-(--b-background) rounded-3xl">
          <h3 class="mb-8 text-xl font-heading font-medium text-(--b-heading)">{{ $data['title'] }}</h3>
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-3 mb-6">
        <div class="pt-12 pb-20 px-8 md:px-12 lg:px-16 bg-(--b-background) rounded-3xl">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="mb-8 text-xl font-heading font-medium text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
        <div class="pt-12 pb-20 px-8 md:px-12 lg:px-16 bg-(--b-background) rounded-3xl">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-8 text-xl font-heading font-medium text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-3">
        <div class="pt-12 pb-20 px-8 md:px-12 lg:px-16 bg-(--b-background) rounded-3xl">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h3 class="mb-8 text-xl font-heading font-medium text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
          @endif
          <div class="chart"></div>
        </div>
      </div>
    </div>
  </div>
</div>
