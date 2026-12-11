<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="flex flex-wrap mb-16 pb-14 text-6xl sm:text-9xl xl:text-9xl text-(--b-heading) font-semibold border-b border-(--b-text)/20 font-heading">{{ $data['title'] }}<svg width="30" height="31" viewbox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M22.1104 0H7.89656C3.53541 0 0 3.54358 0 7.9148V22.1614C0 26.5327 3.53541 30.0763 7.89656 30.0763H22.1104C26.4715 30.0763 30.0069 26.5327 30.0069 22.1614V7.9148C30.0069 3.54358 26.4715 0 22.1104 0Z" fill="currentColor"></path>
        <path d="M15.3529 7.38071C14.3388 6.36424 12.6946 6.36424 11.6805 7.38071C10.6663 8.39718 10.6663 10.0452 11.6805 11.0617L15.812 15.2028C16.8261 16.2192 18.4704 16.2192 19.4845 15.2028C20.4986 14.1863 20.4986 12.5383 19.4845 11.5218L15.3529 7.38071Z" fill="currentColor"></path>
        <path d="M13.4047 14.3978C12.3906 13.3813 10.7464 13.3813 9.73223 14.3978C8.71811 15.4143 8.71811 17.0623 9.73223 18.0788L13.8638 22.2199C14.8779 23.2363 16.5221 23.2363 17.5362 22.2199C18.5504 21.2034 18.5504 19.5554 17.5362 18.5389L13.4047 14.3978Z" fill="currentColor"></path>
      </svg></h1>
    <div class="flex flex-wrap -m-8 mb-20">
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap items-center -m-2">
          <div class="w-full xl:w-1/2 p-2">
            @foreach ($data['plans'] as $item)
            <div class="mb-4 p-10 bg-(--b-heading) rounded-4xl text-(--b-background)">
              <p class="mb-4 text-4xl font-semibold tracking-tight">{{ $item['name'] }}</p>
              <p class="mb-12 flex items-center">{{ $item['price'] }}</p>
              <ul class="mb-12">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="mb-2.5 flex items-center">
                  <div class="mr-4">
                    <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
                  </div>
                  <span class="text-(--b-background) font-medium tracking-tight">{{ $line }}</span>
                </li>
                @endforeach
                </ul>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl bg-transparent border'])
            </div>
            @endforeach
            </div>
          <div class="w-full xl:w-1/2 p-2">
            <div class="bg-(--b-heading) overflow-hidden rounded-4xl text-(--b-background)">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <div class="py-2 px-10 bg-(--b-accent)">
                <p class="text-lg font-medium tracking-tight">{{ $data['subtitle'] }}</p>
              </div>
              @endif
              <div class="p-10">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="mb-4 text-4xl font-semibold tracking-tight">{{ $data['extra_text'] }}</p>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p class="mb-12 flex items-center">{{ $data['extra_text_2'] }}</p>
                @endif
                @if ($elements['items'] && filled($data['items']))
                <ul class="mb-12">
                  @foreach ($data['items'] as $item)
                  <li class="mb-2.5 flex items-center">
                    <div class="mr-4">
                      <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
                    </div>
                    <span class="text-(--b-background) font-medium">{{ $item['text'] }}</span>
                  </li>
                  @endforeach
                  </ul>
                @endif
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl bg-transparent border'])
              </div>
            </div>
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-3xl overflow-hidden rounded-4xl">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-cover', 'placeholderClass' => 'w-full h-full object-cover'])
        </div>
      </div>
      @endif
    </div>
    @if ($elements['secondary_button'])
    <div class="flex flex-wrap justify-center">
      <div class="w-auto">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block p-5 text-center font-semibold text-lg tracking-tight'])</div>
    </div>
    @endif
  </div>
</div>
