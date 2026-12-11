<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-px">
      <div class="w-full md:w-1/2 p-px">
        <div class="text-center bg-(--b-surface) p-6 lg:py-12 lg:px-16 md:rounded-tr-lg hover:shadow-2xl hover:bg-(--b-background) cursor-pointer">
          <span class="flex items-center justify-center w-16 h-16 mb-12 mx-auto bg-(--b-accent)/30 rounded-full text-(--b-button-text)">
            <svg width="18" height="21" viewbox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M8.98457 19.606C8.98457 19.606 16.6566 17.283 16.6566 10.879C16.6566 4.474 16.9346 3.974 16.3196 3.358C15.7036 2.742 9.99057 0.75 8.98457 0.75C7.97857 0.75 2.26557 2.742 1.65057 3.358C1.03457 3.974 1.31257 4.474 1.31257 10.879C1.31257 17.283 8.98457 19.606 8.98457 19.606Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M6.38599 9.87463L8.27799 11.7696L12.176 7.86963" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <h3 class="mb-4 text-2xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-base text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-px">
        <div class="text-center bg-(--b-surface) p-6 lg:py-12 lg:px-16 md:rounded-tr-lg hover:shadow-2xl hover:bg-(--b-background) cursor-pointer">
          <span class="flex items-center justify-center w-16 h-16 mx-auto mb-12 bg-(--b-accent) rounded-full">
            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M10 0.750122C15.108 0.750122 19.25 4.89112 19.25 10.0001C19.25 15.1081 15.108 19.2501 10 19.2501C4.891 19.2501 0.75 15.1081 0.75 10.0001C0.75 4.89112 4.891 0.750122 10 0.750122Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M9.99512 6.20422V10.6232" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M9.995 13.7961H10.005" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-4 text-2xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-base text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-px">
        <div class="text-center bg-(--b-surface) p-6 lg:py-12 lg:px-16 md:rounded-bl-lg hover:shadow-2xl hover:bg-(--b-background) cursor-pointer">
          <span class="shrink-0 flex items-center justify-center w-16 h-16 mb-12 mx-auto bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg width="18" height="20" viewbox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M13.4235 7.4478V5.3008C13.4235 2.7878 11.3855 0.7498 8.87249 0.7498C6.35949 0.7388 4.31349 2.7668 4.30249 5.2808V5.3008V7.4478" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M12.6832 19.2496H5.04224C2.94824 19.2496 1.25024 17.5526 1.25024 15.4576V11.1686C1.25024 9.07359 2.94824 7.37659 5.04224 7.37659H12.6832C14.7772 7.37659 16.4752 9.07359 16.4752 11.1686V15.4576C16.4752 17.5526 14.7772 19.2496 12.6832 19.2496Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M8.86304 12.2028V14.4238" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="mb-4 text-2xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-base text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-px">
        <div class="text-center bg-(--b-surface) p-6 lg:py-12 lg:px-16 md:rounded-br-lg hover:shadow-2xl hover:bg-(--b-background) cursor-pointer">
          <span class="flex items-center justify-center w-16 h-16 mb-12 mx-auto bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg width="22" height="20" viewbox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16.9026 6.8512L12.4593 10.4642C11.6198 11.1302 10.4387 11.1302 9.59919 10.4642L5.11841 6.8512" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M15.9089 19C18.9502 19.0084 21 16.5095 21 13.4384V6.57001C21 3.49883 18.9502 1 15.9089 1H6.09114C3.04979 1 1 3.49883 1 6.57001V13.4384C1 16.5095 3.04979 19.0084 6.09114 19H15.9089Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h3 class="mb-4 text-2xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
          @endif
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <p class="text-base text-(--b-text)">{{ $data['extra_text_6'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
