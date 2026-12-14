<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6">
        <h2 class="pb-title mb-16 md:max-w-md md:ml-auto text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="pb-card p-12 bg-(--b-background)">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="pb-lead mb-5 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-7 text-(--b-heading)">{{ $data['extra_text'] }}</p>
          @endif
          <div class="flex flex-wrap -m-1.5">
            @if ($elements['image'])
            <div class="w-auto p-1.5">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])</div>
            @endif
            <div class="w-auto p-1.5">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h3 class="text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <p class="text-sm text-(--b-text)">{{ $data['extra_text_3'] }}</p>
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center -m-6">
          @foreach ($data['testimonials'] as $item)
          <div class="w-full lg:w-auto p-6">
            <div class="pb-card p-12 bg-(--b-background)">
              <h3 class="pb-heading mb-5 text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="pb-quote mb-7 text-(--b-heading)">{{ $item['quote'] }}</p>
              <div class="flex flex-wrap -m-1.5">
                <div class="w-auto p-1.5">@include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])</div>
                <div class="w-auto p-1.5">
                  <h3 class="text-(--b-heading)">{{ $item['role'] }}</h3>
                  <p class="text-sm text-(--b-text)">{{ $item['text'] }}</p>
                </div>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
