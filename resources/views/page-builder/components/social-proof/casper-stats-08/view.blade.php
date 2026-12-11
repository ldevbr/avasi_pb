<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative max-w-lg lg:max-w-8xl mx-auto px-8 sm:px-20 rounded-3xl overflow-hidden">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="relative z-10 w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
          <div class="max-w-md xl:max-w-xl mx-auto">
            <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl font-medium text-(--b-heading) tracking-tight mb-3">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="max-w-sm xl:max-w-md text-lg text-(--b-heading) mb-16">{{ $data['subtitle'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex h-14 py-2 px-7 mb-5 items-center justify-center text-base font-medium uppercase"><x-slot:after><svg width="25" height="24" viewbox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18.4199 6.62C18.3185 6.37565 18.1243 6.18147 17.8799 6.08C17.7597 6.02876 17.6306 6.00158 17.4999 6H7.49994C7.23472 6 6.98037 6.10536 6.79283 6.29289C6.6053 6.48043 6.49994 6.73478 6.49994 7C6.49994 7.26522 6.6053 7.51957 6.79283 7.70711C6.98037 7.89464 7.23472 8 7.49994 8H15.0899L6.78994 16.29C6.69621 16.383 6.62182 16.4936 6.57105 16.6154C6.52028 16.7373 6.49414 16.868 6.49414 17C6.49414 17.132 6.52028 17.2627 6.57105 17.3846C6.62182 17.5064 6.69621 17.617 6.78994 17.71C6.8829 17.8037 6.9935 17.8781 7.11536 17.9289C7.23722 17.9797 7.36793 18.0058 7.49994 18.0058C7.63195 18.0058 7.76266 17.9797 7.88452 17.9289C8.00638 17.8781 8.11698 17.8037 8.20994 17.71L16.4999 9.41V17C16.4999 17.2652 16.6053 17.5196 16.7928 17.7071C16.9804 17.8946 17.2347 18 17.4999 18C17.7652 18 18.0195 17.8946 18.207 17.7071C18.3946 17.5196 18.4999 17.2652 18.4999 17V7C18.4984 6.86932 18.4712 6.74022 18.4199 6.62Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          </div>
        </div>
        <div class="relative w-full lg:w-1/2 px-4">
          <div class="max-w-xs mx-auto lg:mr-0">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
