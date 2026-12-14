<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="h-full md:max-w-lg">
          <div class="flex flex-wrap h-full -m-6">
            <div class="w-full p-6">
              @if ($elements['items'] && filled($data['items']))
              @foreach ($data['items'] as $item)
              <p class="text-sm mb-7 max-w-max px-5 py-2.5 uppercase text-(--b-heading)">{{ $item['text'] }}</p>
              @endforeach
              @endif
              <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
              </div>
            <div class="w-full self-end p-6"><div class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead mb-1">{{ $data['subtitle'] }}</p>
                @endif
                <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px transition ease-in-out duration-500"></div></div></div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center md:max-w-lg md:mx-auto divide-y divide-(--b-text)/20">
          @foreach ($data['testimonials'] as $item)
          <div class="w-full lg:w-auto">
            <div class="pb-7">
              <p class="pb-quote mb-6 text-(--b-heading)">{{ $item['quote'] }}</p>
              <div class="flex flex-wrap -m-1.5">
                <div class="w-auto p-1.5">@include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])</div>
                <div class="w-auto p-1.5">
                  <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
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
