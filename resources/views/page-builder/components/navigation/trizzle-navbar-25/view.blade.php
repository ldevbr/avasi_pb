<div class="overflow-x-clip">
  <div class="p-8">
    <div class="flex flex-wrap items-center justify-between -mx-2">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full md:w-auto px-2 mb-8 md:mb-0">
        <h4 class="text-2xl font-bold text-(--b-background) leading-5">{{ $data['subtitle'] }}</h4>
      </div>
      @endif
      <div class="w-full md:w-auto px-2">
        <div class="flex flex-wrap items-center -m-2">
          <div class="w-auto p-2">
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary inline-flex h-12 py-1 px-6 items-center font-semibold"><x-slot:before><svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.5 9C16.279 9 16.067 9.0878 15.9107 9.24408C15.7545 9.40036 15.6667 9.61232 15.6667 9.83333V14.8333C15.6667 15.0543 15.5789 15.2663 15.4226 15.4226C15.2663 15.5789 15.0543 15.6667 14.8333 15.6667H3.16666C2.94564 15.6667 2.73368 15.5789 2.5774 15.4226C2.42112 15.2663 2.33332 15.0543 2.33332 14.8333V3.16667C2.33332 2.94565 2.42112 2.73369 2.5774 2.57741C2.73368 2.42113 2.94564 2.33333 3.16666 2.33333H8.16666C8.38767 2.33333 8.59963 2.24554 8.75591 2.08926C8.91219 1.93298 8.99999 1.72101 8.99999 1.5C8.99999 1.27899 8.91219 1.06702 8.75591 0.910744C8.59963 0.754464 8.38767 0.666667 8.16666 0.666667H3.16666C2.50362 0.666667 1.86773 0.930059 1.39889 1.3989C0.930049 1.86774 0.666656 2.50363 0.666656 3.16667V14.8333C0.666656 15.4964 0.930049 16.1323 1.39889 16.6011C1.86773 17.0699 2.50362 17.3333 3.16666 17.3333H14.8333C15.4964 17.3333 16.1322 17.0699 16.6011 16.6011C17.0699 16.1323 17.3333 15.4964 17.3333 14.8333V9.83333C17.3333 9.61232 17.2455 9.40036 17.0892 9.24408C16.933 9.0878 16.721 9 16.5 9ZM3.99999 9.63333V13.1667C3.99999 13.3877 4.08779 13.5996 4.24407 13.7559C4.40035 13.9122 4.61231 14 4.83332 14H8.36666C8.47633 14.0006 8.58505 13.9796 8.68658 13.9381C8.78811 13.8967 8.88046 13.8356 8.95832 13.7583L14.725 7.98333L17.0917 5.66667C17.1698 5.5892 17.2318 5.49703 17.2741 5.39548C17.3164 5.29393 17.3382 5.18501 17.3382 5.075C17.3382 4.96499 17.3164 4.85607 17.2741 4.75452C17.2318 4.65297 17.1698 4.5608 17.0917 4.48333L13.5583 0.908333C13.4809 0.830226 13.3887 0.768231 13.2871 0.725924C13.1856 0.683617 13.0767 0.661835 12.9667 0.661835C12.8566 0.661835 12.7477 0.683617 12.6462 0.725924C12.5446 0.768231 12.4525 0.830226 12.375 0.908333L10.025 3.26667L4.24166 9.04167C4.16442 9.11953 4.10332 9.21188 4.06185 9.31341C4.02038 9.41494 3.99936 9.52366 3.99999 9.63333ZM12.9667 2.675L15.325 5.03333L14.1417 6.21667L11.7833 3.85833L12.9667 2.675ZM5.66666 9.975L10.6083 5.03333L12.9667 7.39167L8.02499 12.3333H5.66666V9.975Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
          </div>
          @if ($elements['secondary_button'])
          <div class="w-auto p-2">
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn inline-flex h-12 py-1 px-5 items-center font-semibold"><x-slot:before><svg width="15" height="14" viewbox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3333 6.16668H8.33334V1.16668C8.33334 0.945663 8.24555 0.733702 8.08927 0.577421C7.93299 0.421141 7.72102 0.333344 7.50001 0.333344C7.279 0.333344 7.06703 0.421141 6.91075 0.577421C6.75447 0.733702 6.66668 0.945663 6.66668 1.16668V6.16668H1.66668C1.44566 6.16668 1.2337 6.25447 1.07742 6.41075C0.921141 6.56703 0.833344 6.779 0.833344 7.00001C0.833344 7.22102 0.921141 7.43299 1.07742 7.58927C1.2337 7.74555 1.44566 7.83334 1.66668 7.83334H6.66668V12.8333C6.66668 13.0544 6.75447 13.2663 6.91075 13.4226C7.06703 13.5789 7.279 13.6667 7.50001 13.6667C7.72102 13.6667 7.93299 13.5789 8.08927 13.4226C8.24555 13.2663 8.33334 13.0544 8.33334 12.8333V7.83334H13.3333C13.5544 7.83334 13.7663 7.74555 13.9226 7.58927C14.0789 7.43299 14.1667 7.22102 14.1667 7.00001C14.1667 6.779 14.0789 6.56703 13.9226 6.41075C13.7663 6.25447 13.5544 6.16668 13.3333 6.16668Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
          </div>
          @endif
        </div>
      </div>
      <div class="w-full px-2 mt-8">
        <ul class="flex flex-wrap -mb-4">
          @if ($elements['link'])
          <li class="mb-4 mr-8">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block pb-4 font-semibold border-b'])</li>
          @endif
          @if ($elements['link_2'])
          <li class="mb-4 mr-8">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block pb-4 text-(--b-text) font-semibold border-b border-transparent hover:border-(--b-text)/20 transition duration-200'])</li>
          @endif
          @if ($elements['link_3'])
          <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block pb-4 text-(--b-text) font-semibold border-b border-transparent hover:border-(--b-text)/20 transition duration-200'])</li>
          @endif
        </ul>
      </div>
    </div>
  </div>
</div>
