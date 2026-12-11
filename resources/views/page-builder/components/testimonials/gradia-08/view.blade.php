<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container mx-auto px-4">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6">
        <h2 class="mb-16 md:max-w-md md:ml-auto font-heading font-semibold text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="p-12 bg-(--b-background) rounded-10">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="mb-5 font-heading font-medium text-xl text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-7 text-lg text-(--b-heading)">{{ $data['extra_text'] }}</p>
          @endif
          <div class="flex flex-wrap -m-1.5">
            @if ($elements['image'])
            <div class="w-auto p-1.5">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])</div>
            @endif
            <div class="w-auto p-1.5">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h3 class="font-heading font-semibold text-(--b-heading) text-lg">{{ $data['extra_text_2'] }}</h3>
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
            <div class="p-12 bg-(--b-background) rounded-10">
              <h3 class="mb-5 font-heading font-medium text-xl text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="mb-7 text-lg text-(--b-heading)">{{ $item['quote'] }}</p>
              <div class="flex flex-wrap -m-1.5">
                <div class="w-auto p-1.5">@include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])</div>
                <div class="w-auto p-1.5">
                  <h3 class="font-heading font-semibold text-(--b-heading) text-lg">{{ $item['role'] }}</h3>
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
