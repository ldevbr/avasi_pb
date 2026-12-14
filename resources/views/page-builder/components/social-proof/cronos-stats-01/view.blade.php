  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap items-center -m-4">
            @foreach ($data['stats'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/4 p-4 mb-6 lg:mb-0">
                <div class="text-center">
                    <svg class="mx-auto mb-6" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M39 32H34V5C34 2.23858 31.7614 0 29 0H4C1.79086 0 0 1.79086 0 4C0 6.20914 1.79086 8 4 8H6V36C6 38.2091 7.79086 40 10 40H35C37.7614 40 40 37.7614 40 35V33C40 32.4477 39.5523 32 39 32ZM32 5V32H13C12.4477 32 12 32.4477 12 33V36C12 37.1046 11.1046 38 9.99999 38C8.89542 38 7.99999 37.1046 7.99999 36V4C7.99999 3.27143 7.8052 2.58835 7.46486 2H29C30.6568 2 32 3.34315 32 5ZM14 34V36C14 36.7286 13.8052 37.4117 13.4649 38H35C36.6568 38 38 36.6569 38 35V34H14ZM6 4V6H4C2.89543 6 2 5.10457 2 4C2 2.89543 2.89543 2 4 2C5.10457 2 6 2.89543 6 4ZM13 10C12.4477 10 12 9.55229 12 9C12 8.44771 12.4477 8 13 8H27C27.5523 8 28 8.44771 28 9C28 9.55229 27.5523 10 27 10H13ZM12 15C12 15.5523 12.4477 16 13 16H27C27.5523 16 28 15.5523 28 15C28 14.4477 27.5523 14 27 14H13C12.4477 14 12 14.4477 12 15ZM13 22C12.4477 22 12 21.5523 12 21C12 20.4477 12.4477 20 13 20H27C27.5523 20 28 20.4477 28 21C28 21.5523 27.5523 22 27 22H13ZM12 27C12 27.5523 12.4477 28 13 28H23C23.5523 28 24 27.5523 24 27C24 26.4477 23.5523 26 23 26H13C12.4477 26 12 26.4477 12 27Z" fill="currentColor"></path>
                    </svg>
                    <h3 class="pb-stat text-(--b-heading)">{{ $item['value'] }}</h3>
                    <p class="text-(--b-text)">{{ $item['label'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
  @endif
