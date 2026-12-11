<div class="overflow-x-clip">
  <div class="container px-4 pb-20 mx-auto">
    <h2 class="lg:mb-32 text-5xl lg:text-6xl 2xl:text-7xl font-bold font-heading text-(--b-heading) text-center">{{ $data['title'] }}</h2>
    <div class="hidden lg:block max-w-6xl mx-auto">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h4 class="inline-block mb-6 text-lg text-(--b-accent) font-bold">{{ $data['subtitle'] }}</h4>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <p class="max-w-sm text-lg text-(--b-heading) leading-loose">{{ $data['extra_text'] }}</p>
      @endif
    </div>
  </div>
  <div class="bg-(--b-accent)/10 pt-20 pb-20 2xl:pb-40">
    <div class="container px-4 mx-auto">
      <div class="max-w-6xl mx-auto">
        <div class="flex flex-wrap -mx-2">
          @if ($elements['items'] && filled($data['items']))
          <div class="hidden lg:block w-full lg:w-1/3 px-2">
            <ul class="text-xl">
              @foreach ($data['items'] as $item)
              <li class="mb-8">{{ $item['text'] }}</li>
              @endforeach
              </ul>
          </div>
          @endif
          @foreach ($data['plans'] as $item)
          <div class="w-full lg:w-1/3 px-2 mb-8 lg:mb-0">
            <div class="px-8 py-10 lg:-mt-72 rounded-3xl bg-(--b-heading) text-center text-(--b-background)">
              <div class="mb-14 pb-8 border-b border-(--b-background)/20">
                <h3 class="mb-12 text-3xl font-bold font-heading text-(--b-heading)">{{ $item['name'] }}</h3>
                <div class="flex justify-center">
                  <span class="text-2xl font-bold text-(--b-accent)">{{ $item['text'] }}</span>
                  <p class="text-5xl font-bold text-(--b-accent)">{{ $item['price'] }}</p>
                </div>
              </div>
              <ul class="mb-8">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="py-4 text-lg rounded-2xl bg-(--b-accent)/10">{{ $line }}</li>
                @endforeach
                <li class="py-4 flex items-center justify-center text-lg rounded-2xl bg-(--b-accent)/10">
                  <span class="lg:hidden mr-2">{{ $item['extra_text'] }}</span>
                  <svg class="mr-2" width="16" height="2" viewbox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg"><line y1="1.35" x2="16" y2="1.35" stroke="currentColor" stroke-width="1.3"></line></svg>
                  <span>{{ $item['extra_text_2'] }}</span>
                </li>
                <li class="py-4 flex items-center justify-center text-lg">
                  <span class="lg:hidden mr-2">{{ $item['extra_text_3'] }}</span>
                  <svg class="mr-2" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.81671 15.0418L0 8.2251L0.90027 7.32483L6.81671 13.2413L19.0997 0.958252L20 1.85852L6.81671 15.0418Z" fill="currentColor"></path>
                  </svg>
                  <span>{{ $item['extra_text_4'] }}</span>
                </li>
                </ul>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block px-12 py-4 font-bold'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
