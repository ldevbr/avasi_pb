<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex justify-center">
      <div class="relative overflow-hidden rounded-3xl">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:scale-105 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'transform hover:scale-105 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
        @endif
        <div class="absolute left-0 top-0 px-14 py-11 w-3/4 md:w-1/2 bg-(--b-background)/30 overflow-y-auto h-full">
          <svg class="mb-20" width="47" height="36" viewbox="0 0 47 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 36V25.6999C0 22.7377 0.554721 19.6578 1.66416 16.46C2.80722 13.2286 4.35372 10.1823 6.30365 7.32118C8.2872 4.42637 10.5061 1.98598 12.9603 0L21.4324 5.5035C19.4489 8.4993 17.7847 11.6297 16.4399 14.8948C15.1288 18.1262 14.49 21.6943 14.5236 25.5989V36H0ZM25.5676 36V25.6999C25.5676 22.7377 26.1223 19.6578 27.2318 16.46C28.3748 13.2286 29.9213 10.1823 31.8712 7.32118C33.8548 4.42637 36.0737 1.98598 38.5279 0L47 5.5035C45.0165 8.4993 43.3523 11.6297 42.0075 14.8948C40.6964 18.1262 40.0576 21.6943 40.0912 25.5989V36H25.5676Z" fill="currentColor"></path>
          </svg>
          <h3 class="mb-8 text-3xl font-semibold leading-snug text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h4 class="mb-1 font-bold text-(--b-heading)">{{ $data['subtitle'] }}</h4>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-text) font-medium">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
