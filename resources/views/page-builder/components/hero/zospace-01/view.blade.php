<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="relative flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 2xl:w-2/5 px-4 mb-12 mb:mb-0">
        <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full snap-start">
                    @if ($elements['badge'] && filled($data['badge']))
                    <span class="text-xl lg:text-2xl font-bold text-transparent bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-accent)">{{ $data['badge'] }}</span>
                    @endif
                    <h2 class="max-w-lg lg:max-w-md 2xl:max-w-none mt-7 mb-12 mb:mb-20 text-6xl lg:text-7xl 2xl:text-9xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="mb-12 lg:mb-24 text-lg text-(--b-heading) opacity-90">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full snap-start">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <span class="text-xl lg:text-2xl font-bold text-transparent bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-accent)">{{ $data['extra_text'] }}</span>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h2 class="max-w-lg lg:max-w-md 2xl:max-w-none mt-7 mb-12 mb:mb-20 text-6xl lg:text-7xl 2xl:text-9xl text-(--b-heading) font-bold font-heading">{{ $data['extra_text_2'] }}</h2>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <p class="mb-12 lg:mb-24 text-lg text-(--b-heading) opacity-90">{{ $data['extra_text_3'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full snap-start">
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <span class="text-xl lg:text-2xl font-bold text-transparent bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-accent)">{{ $data['extra_text_4'] }}</span>
                    @endif
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h2 class="max-w-lg lg:max-w-md 2xl:max-w-none mt-7 mb-12 mb:mb-20 text-6xl lg:text-7xl 2xl:text-9xl text-(--b-heading) font-bold font-heading">{{ $data['extra_text_5'] }}</h2>
                    @endif
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <p class="mb-12 lg:mb-24 text-lg text-(--b-heading) opacity-90">{{ $data['extra_text_6'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex flex-wrap items-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block mr-14 px-12 py-5 text-lg font-bold'])
            <div class="w-full sm:w-auto mt-8 sm:mt-0 flex">
            <span class="p-2">
                <svg width="11" height="20" viewbox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.7597 18.6258C11.0801 18.942 11.0801 19.4502 10.7597 19.7641C10.4393 20.0781 9.92164 20.0792 9.60124 19.7641L0.240298 10.569C-0.0801018 10.255 -0.0801017 9.74688 0.240298 9.43061L9.60124 0.235462C9.92164 -0.0784849 10.4393 -0.0784848 10.7597 0.235462C11.0801 0.550571 11.0801 1.05986 10.7597 1.37381L2.22247 10.0004L10.7597 18.6258Z" fill="white"></path>
                </svg>
            </span>
            <span class="py-2 px-4">
                <svg width="2" height="24" viewbox="0 0 2 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 0L1 24" stroke="white" stroke-opacity="0.24"></path>
                </svg>
            </span>
            <span class="p-2">
                <svg width="11" height="20" viewbox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.2403 1.37424C-0.0801003 1.05797 -0.0801003 0.549844 0.2403 0.235898C0.5607 -0.0780496 1.07836 -0.0792131 1.39876 0.235898L10.7597 9.43104C11.0801 9.74499 11.0801 10.2531 10.7597 10.5694L1.39876 19.7645C1.07836 20.0785 0.560699 20.0785 0.240298 19.7645C-0.0801019 19.4494 -0.0801019 18.9401 0.240298 18.6262L8.77752 9.99964L0.2403 1.37424Z" fill="white"></path>
                </svg>
            </span>
            </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 2xl:w-3/5 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-contain', 'placeholderClass' => 'w-full h-full object-contain'])
      </div>
      @endif
    </div>
  </div>
</div>
