<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto mb-20 text-center">
      <h3 class="font-heading text-5xl font-bold text-(--b-heading) mb-5">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mb-6 -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-6">
        <div class="py-10 px-5 sm:px-10 bg-(--b-surface)">
          <div class="flex mb-5 items-center">
            <div class="inline-flex w-14 h-14 mr-5 items-center justify-center bg-linear-to-br from-(--b-accent) via-(--b-accent) to-(--b-accent)">
              <svg width="25" height="23" viewbox="0 0 25 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M21.4424 15.5828C21.103 15.2435 20.6709 15.0122 20.2004 14.9181L17.2988 14.3378C15.7088 14.0198 14.0582 14.2408 12.6079 14.966L12.2222 15.1588C10.7719 15.884 9.12124 16.105 7.53124 15.787L5.18363 15.3175C4.38675 15.1581 3.56294 15.4076 2.9883 15.9822M7.55393 1.69434H17.2762L16.0609 2.90961V9.19451C16.0609 9.83914 16.317 10.4574 16.7728 10.9132L22.8492 16.9896C24.3803 18.5207 23.2959 21.1388 21.1305 21.1388H3.69959C1.53419 21.1388 0.449762 18.5207 1.98093 16.9896L8.05732 10.9132C8.51313 10.4574 8.76921 9.83914 8.76921 9.19451V2.90961L7.55393 1.69434Z" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
            <h4 class="text-2xl font-bold text-(--b-heading)">{{ $item['title'] }}</h4>
          </div>
          <p class="text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
