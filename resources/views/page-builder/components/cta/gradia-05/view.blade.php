<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="p-16 rounded-10">
      <div class="flex flex-wrap items-center justify-between -m-6">
        <div class="w-full md:w-1/2 p-6">
          <div class="md:max-w-md">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="mb-5 font-heading font-medium text-xl text-(--b-heading)/60">{{ $data['badge'] }}</p>
            @endif
            <h2 class="font-heading font-bold text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
        </div>
        <div class="w-full md:w-1/2 p-6">
          <div class="flex flex-wrap justify-end -m-2">
            <div class="w-full xl:w-auto p-2">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary font-heading py-5 px-10 block w-full uppercase text-xs tracking-px font-bold'])
            </div>
            <div class="w-full xl:w-auto p-2">
              <span class="font-heading py-4 px-8 block w-full uppercase text-xs tracking-px text-(--b-background) font-bold bg-transparent border hover:border-(--b-text)/20 border-(--b-text)/20 rounded-md">
                <div class="flex items-center justify-center py-0.5">
                  <svg class="mr-2.5" width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.18003 13.4261C6.8586 14.3918 5 13.448 5 11.8113V5.43865C5 3.80198 6.8586 2.85821 8.18003 3.82387L12.5403 7.01022C13.6336 7.80916 13.6336 9.44084 12.5403 10.2398L8.18003 13.4261Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  @if ($elements['note'] && filled($data['note']))
                  <p>{{ $data['note'] }}</p>
                  @endif
                </div>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
