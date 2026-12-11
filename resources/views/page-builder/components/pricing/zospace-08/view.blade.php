<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-16 md:mb-24 text-center">
      <h2 class="mb-8 md:mb-14 text-5xl lg:text-6xl 2xl:text-7xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-7xl mx-auto">
      @foreach ($data['plans'] as $item)
      <div class="p-6 lg:p-12 mb-8 bg-(--b-surface) rounded-3xl">
        <div class="flex flex-wrap items-center -mx-4">
          <div class="w-full lg:w-1/6 px-4 mb-10 lg:mb-0">
            <h3 class="text-3xl font-bold font-heading text-(--b-heading)">{{ $item['name'] }}</h3>
          </div>
          <div class="w-full md:w-1/2 lg:w-2/6 px-4 mb-10 lg:mb-0">
            <ul class="text-base lg:text-lg text-(--b-heading)">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex items-center mb-6">
                <svg class="w-5 h-4 mr-6" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M6.81671 15.0418L0 8.2251L0.90027 7.32483L6.81671 13.2413L19.0997 0.958252L20 1.85852L6.81671 15.0418Z" fill="white"></path>
                </svg>
                <span>{{ $line }}</span>
              </li>
              @endforeach
              </ul>
          </div>
          <div class="w-full md:w-1/2 lg:w-2/6 px-4 mb-10 lg:mb-0 text-center lg:border-l border-(--b-text)/20">
            <h3 class="mb-3 text-lg font-bold text-(--b-accent)">{{ $item['text'] }}</h3>
            <div class="mb-1 flex justify-center font-bold text-(--b-heading)">
              <span class="self-start inline-block mr-1 text-xl">{{ $item['extra_text'] }}</span>
              <p class="self-end text-5xl">{{ $item['price'] }}</p>
            </div>
            <p class="mb-10 text-lg text-(--b-heading)">{{ $item['period'] }}</p>
          </div>
          <div class="w-full lg:w-1/6 px-4 text-center lg:text-right">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block w-full py-4 px-6 text-center font-bold'])</div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
