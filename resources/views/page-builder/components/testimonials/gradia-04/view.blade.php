<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="h-full md:max-w-lg">
          <div class="flex flex-wrap h-full -m-6">
            <div class="w-full p-6">
              @if ($elements['items'] && filled($data['items']))
              @foreach ($data['items'] as $item)
              <p class="mb-7 font-heading max-w-max px-5 py-2.5 uppercase font-semibold text-xs tracking-wider text-(--b-background) bg-gradient-green rounded-10">{{ $item['text'] }}</p>
              @endforeach
              @endif
              <h2 class="mb-6 font-heading font-semibold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
              </div>
            <div class="w-full self-end p-6"><span class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="mb-1">{{ $data['subtitle'] }}</p>
                @endif
                <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px bg-gradient-cyan transition ease-in-out duration-500"></div></span></div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center md:max-w-lg md:mx-auto divide-y divide-(--b-text)/20">
          @foreach ($data['testimonials'] as $item)
          <div class="w-full lg:w-auto">
            <div class="pb-7">
              <p class="mb-6 text-(--b-heading) text-base">{{ $item['quote'] }}</p>
              <div class="flex flex-wrap -m-1.5">
                <div class="w-auto p-1.5">@include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])</div>
                <div class="w-auto p-1.5">
                  <h3 class="font-heading text-(--b-heading) font-semibold text-lg">{{ $item['name'] }}</h3>
                  <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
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
