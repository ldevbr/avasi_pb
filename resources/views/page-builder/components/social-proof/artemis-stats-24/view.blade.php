<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-4">
      <div class="w-full lg:w-1/2 p-4">
        <div class="p-6 bg-(--b-background) rounded-sm">
          <h3 class="text-xl font-bold text-(--b-heading)">{{ $data['title'] }}</h3>
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 p-4">
        <div class="p-6 bg-(--b-background) rounded-sm">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="text-xl font-bold text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 p-4">
        <div class="p-6 bg-(--b-background) rounded-sm">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="text-xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 p-4">
        <div class="p-6 bg-(--b-background) rounded-sm">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h3 class="text-xl font-bold text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
          @endif
          <div class="chart"></div>
        </div>
      </div>
    </div>
  </div>
</div>
