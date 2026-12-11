<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative max-w-xl text-center mx-auto mb-16">
      <h2 class="font-heading mb-4 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-nowrap justify-center -m-3 mb-3">
        @foreach ($data['testimonials'] as $item)
        <div class="shrink-0 w-96 p-3">
          <div class="p-6 bg-(--b-background) border border-(--b-text)/20 hover:border-(--b-text)/20 rounded-xl transition duration-200">
            <div class="flex flex-wrap justify-between -m-2 mb-6">
              <div class="w-auto p-2">
                <div class="flex flex-wrap items-center -m-1.5">
                  <div class="w-auto p-1.5">
                    @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
                  </div>
                  <div class="w-auto p-1.5">
                    <h3 class="font-semibold tracking-tight text-(--b-heading)">{{ $item['name'] }}</h3>
                    <span class="text-sm tracking-tight">{{ $item['role'] }}</span>
                  </div>
                </div>
              </div>
              <div class="w-auto p-2">
                <svg width="24" height="20" viewbox="0 0 24 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M20.9465 5.42638C20.9603 5.62475 20.9603 5.82313 20.9603 6.02338C20.9603 12.123 16.3168 19.1578 7.82588 19.1578V19.154C5.31752 19.1576 2.86113 18.4393 0.75 17.0846C1.11475 17.1285 1.48125 17.1504 1.84875 17.1513C3.92771 17.1529 5.94685 16.4556 7.58175 15.1714C6.61849 15.1532 5.68501 14.8344 4.9118 14.2597C4.13859 13.6849 3.56431 12.8829 3.26925 11.9658C3.96085 12.0991 4.67382 12.0719 5.35325 11.8863C3.19975 11.4511 1.65037 9.55901 1.65037 7.3615V7.30301C2.29236 7.66058 3.01085 7.85872 3.74538 7.88076C1.71713 6.52513 1.09188 3.82675 2.31663 1.717C3.47554 3.14312 4.92149 4.3095 6.56056 5.14038C8.19963 5.97125 9.99515 6.44804 11.8305 6.53975C11.6475 5.75205 11.6745 4.93011 11.9089 4.15613C12.1432 3.38215 12.5767 2.68327 13.1659 2.12937C15.0251 0.381619 17.9493 0.471244 19.697 2.3295C20.7308 2.1254 21.7221 1.74642 22.6284 1.20887C22.2838 2.2777 21.5626 3.18496 20.5991 3.76187C21.5142 3.65406 22.4078 3.40911 23.25 3.03525C22.6305 3.963 21.8505 4.77265 20.9465 5.42638Z" fill="currentColor"></path>
                </svg>
              </div>
            </div>
            <p>{{ $item['quote'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-nowrap justify-center -m-3">
        @foreach ($data['items'] as $item)
        <div class="shrink-0 w-96 p-3">
          <div class="p-6 bg-(--b-background) border border-(--b-text)/20 hover:border-(--b-text)/20 rounded-xl transition duration-200">
            <div class="flex flex-wrap justify-between -m-2 mb-6">
              <div class="w-auto p-2">
                <div class="flex flex-wrap items-center -m-1.5">
                  <div class="w-auto p-1.5">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  </div>
                  <div class="w-auto p-1.5">
                    <h3 class="font-semibold tracking-tight text-(--b-heading)">{{ $item['title'] }}</h3>
                    <span class="text-sm tracking-tight">{{ $item['text'] }}</span>
                  </div>
                </div>
              </div>
              <div class="w-auto p-2">
                <svg width="24" height="20" viewbox="0 0 24 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M20.9465 5.42638C20.9603 5.62475 20.9603 5.82313 20.9603 6.02338C20.9603 12.123 16.3168 19.1578 7.82588 19.1578V19.154C5.31752 19.1576 2.86113 18.4393 0.75 17.0846C1.11475 17.1285 1.48125 17.1504 1.84875 17.1513C3.92771 17.1529 5.94685 16.4556 7.58175 15.1714C6.61849 15.1532 5.68501 14.8344 4.9118 14.2597C4.13859 13.6849 3.56431 12.8829 3.26925 11.9658C3.96085 12.0991 4.67382 12.0719 5.35325 11.8863C3.19975 11.4511 1.65037 9.55901 1.65037 7.3615V7.30301C2.29236 7.66058 3.01085 7.85872 3.74538 7.88076C1.71713 6.52513 1.09188 3.82675 2.31663 1.717C3.47554 3.14312 4.92149 4.3095 6.56056 5.14038C8.19963 5.97125 9.99515 6.44804 11.8305 6.53975C11.6475 5.75205 11.6745 4.93011 11.9089 4.15613C12.1432 3.38215 12.5767 2.68327 13.1659 2.12937C15.0251 0.381619 17.9493 0.471244 19.697 2.3295C20.7308 2.1254 21.7221 1.74642 22.6284 1.20887C22.2838 2.2777 21.5626 3.18496 20.5991 3.76187C21.5142 3.65406 22.4078 3.40911 23.25 3.03525C22.6305 3.963 21.8505 4.77265 20.9465 5.42638Z" fill="currentColor"></path>
                </svg>
              </div>
            </div>
            <p>{{ $item['extra_text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
