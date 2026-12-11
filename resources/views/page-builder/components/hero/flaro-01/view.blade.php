<div class="overflow-x-clip">
  <div class="overflow-hidden">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -m-8">
        <div class="w-full md:w-1/2 p-8">
          <div class="inline-block mb-6 px-2 py-1 font-semibold bg-(--b-accent)/10 rounded-full">
            <div class="flex flex-wrap items-center -m-1">
              @if ($elements['link'])
              <div class="w-auto p-1">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-sm'])</div>
              @endif
              <div class="w-auto p-1">
                <svg width="15" height="15" viewbox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.66667 3.41675L12.75 7.50008M12.75 7.50008L8.66667 11.5834M12.75 7.50008L2.25 7.50008" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            </div>
          </div>
          <h1 class="mb-6 text-6xl md:text-8xl lg:text-9xl font-bold font-heading md:max-w-xl leading-none text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-11 text-lg text-(--b-heading) font-medium md:max-w-md">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <div class="flex flex-wrap -m-2.5 mb-20">
            <div class="w-full md:w-auto p-2.5">
              <div class="block">
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border ease-in-out'])
              </div>
            </div>
            <div class="w-full md:w-auto p-2.5">
              <div class="block">
                <span class="py-4 px-9 w-full font-semibold border border-(--b-text)/20 hover:border-(--b-text)/20 rounded-xl focus:ring-3 focus:ring-(--b-text)/20 bg-transparent hover:bg-(--b-surface) transition ease-in-out duration-200">
                  <div class="flex flex-wrap justify-center items-center -m-1">
                    <div class="w-auto p-1">
                      <svg width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2.75 3.75C2.75 2.92157 3.42157 2.25 4.25 2.25H6.70943C7.03225 2.25 7.31886 2.45657 7.42094 2.76283L8.5443 6.13291C8.66233 6.48699 8.50203 6.87398 8.1682 7.0409L6.47525 7.88737C7.30194 9.72091 8.77909 11.1981 10.6126 12.0247L11.4591 10.3318C11.626 9.99796 12.013 9.83767 12.3671 9.9557L15.7372 11.0791C16.0434 11.1811 16.25 11.4677 16.25 11.7906V14.25C16.25 15.0784 15.5784 15.75 14.75 15.75H14C7.7868 15.75 2.75 10.7132 2.75 4.5V3.75Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                    @if ($elements['note'] && filled($data['note']))
                    <div class="w-auto p-1">
                      <span>{{ $data['note'] }}</span>
                    </div>
                    @endif
                  </div>
                </span>
              </div>
            </div>
          </div>
          @if ($elements['logos'] && filled($data['logos']))
          <div class="flex flex-wrap -m-3">
            @foreach ($data['logos'] as $item)
            <div class="w-auto p-3">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
            </div>
            @endforeach
            </div>
          @endif
        </div>
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-8">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-16 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'transform hover:-translate-y-16 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
