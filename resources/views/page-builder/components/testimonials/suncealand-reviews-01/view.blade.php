<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-between items-center -mx-4 mb-16">
      <div class="hidden md:block w-auto px-4">
        <span class="inline-block p-1">
          <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.99906 16L9.41406 14.585L3.82906 9L2.74902 8L3.82906 7L9.41406 1.415L7.99906 8.29971e-07L-0.000937716 8L7.99906 16Z" fill="currentColor"></path>
          </svg>
        </span>
      </div>
      <div class="w-full md:w-2/3 px-4">
        <div class="max-w-4xl mx-auto text-center">
          <div class="inline-flex items-center px-5 py-2 bg-(--b-background) rounded-full mb-14">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="uppercase text-sm font-medium tracking-tight">{{ $data['badge'] }}</span>
            @endif
          </div>
          <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-5 snap-start">
                    <h3 class="font-heading leading-snug text-3xl lg:text-4xl 2xl:text-5xl font-medium mb-14 text-(--b-heading)">{{ $data['title'] }}</h3>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h4 class="text-2xl font-medium text-(--b-heading)">{{ $data['subtitle'] }}</h4>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <span>{{ $data['extra_text'] }}</span>
                    @endif
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h3 class="font-heading leading-snug text-3xl lg:text-4xl 2xl:text-5xl font-medium mb-14 text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h4 class="text-2xl font-medium text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <span>{{ $data['extra_text_4'] }}</span>
                    @endif
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h3 class="font-heading leading-snug text-3xl lg:text-4xl 2xl:text-5xl font-medium mb-14 text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
                    @endif
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <h4 class="text-2xl font-medium text-(--b-heading)">{{ $data['extra_text_6'] }}</h4>
                    @endif
                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                    <span>{{ $data['extra_text_7'] }}</span>
                    @endif
                </div>
            </div>
          </div>
        </div>
      </div>
      <div class="md:hidden w-full px-4 mt-20 text-center">
        <span class="inline-block p-1 mr-2">
          <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.99906 16L9.41406 14.585L3.82906 9L2.74902 8L3.82906 7L9.41406 1.415L7.99906 8.29971e-07L-0.000937716 8L7.99906 16Z" fill="currentColor"></path>
          </svg>
        </span>
        <span class="inline-block p-1">
          <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2.00094 0L0.585938 1.415L6.17094 7L7.25098 8L6.17094 9L0.585938 14.585L2.00094 16L10.0009 8L2.00094 0Z" fill="currentColor"></path>
          </svg>
        </span>
      </div>
      <div class="hidden md:block w-auto px-4">
        <span class="inline-block p-1">
          <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2.00094 0L0.585938 1.415L6.17094 7L7.25098 8L6.17094 9L0.585938 14.585L2.00094 16L10.0009 8L2.00094 0Z" fill="currentColor"></path>
          </svg>
        </span>
      </div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-wrap -mx-3">
        @foreach ($data['items'] as $item)
        <div class="w-full sm:w-1/2 px-3 mb-6 md:mb-0">
          <div class="pt-12 pb-14 px-8 text-center bg-(--b-background) rounded-3xl">
            <div class="flex mb-6 items-center justify-center">
              <svg class="mr-1" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                <defs><rect width="22" height="22" fill="white"></rect></defs>
              </svg>
              <svg class="mr-1" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                <defs><rect width="22" height="22" fill="white"></rect></defs>
              </svg>
              <svg class="mr-1" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                <defs><rect width="22" height="22" fill="white"></rect></defs>
              </svg>
              <svg class="mr-1" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                <defs><rect width="22" height="22" fill="white"></rect></defs>
              </svg>
              <svg width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                <defs><rect width="22" height="22" fill="white"></rect></defs>
              </svg>
            </div>
            <h5 class="text-2xl font-semibold text-(--b-heading)">{{ $item['title'] }}</h5>
            <span>{{ $item['text'] }}</span>
          </div>
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
