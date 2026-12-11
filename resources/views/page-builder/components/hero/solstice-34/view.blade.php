<div class="overflow-hidden relative overflow-x-clip">
  <div class="h-5"></div>
  <div class="bg-(--b-accent) relative z-10">
    <div class="container px-4 mx-auto">
      <div class="absolute left-1/2 transform -translate-x-1/2 top-0 w-full">
        <div class="flex justify-center gap-6">
          <div>
            <div class="hidden xl:block w-80 h-80 rounded-3xl mb-6"></div>
            <div class="hidden xl:block bg-(--b-accent) rounded-3xl pt-6 px-12 relative">
              @if ($elements['badge'] && filled($data['badge']))
              <div class="absolute bottom-4 left-4">
                <div class="bg-(--b-heading) px-2 py-1 rounded-md text-sm font-semibold text-(--b-background)">{{ $data['badge'] }}</div>
              </div>
              @endif
              @if ($elements['image'])
              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              @endif
            </div>
          </div>
          <div class="hidden md:block w-80 h-80 rounded-3xl"></div>
          <div class="hidden md:block w-80 h-80 rounded-3xl"></div>
          <div>
            <div class="hidden xl:block w-80 h-80 rounded-3xl mb-32"></div>
            <div class="hidden xl:block bg-(--b-accent)/10 rounded-3xl pt-6 px-12 relative">
              <div class="absolute bottom-4 left-4">
                <div class="bg-(--b-heading) px-2 py-1 rounded-md flex items-center gap-2 text-(--b-background)">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                    <mask fill="white">
                      <path d="M12.0002 11.1667C11.8935 11.1667 11.7935 11.1333 11.7002 11.0667C11.4802 10.9 11.4335 10.5867 11.6002 10.3667C12.6468 8.97334 12.6468 7.02668 11.6002 5.63334C11.4335 5.41334 11.4802 5.10001 11.7002 4.93334C11.9202 4.76668 12.2335 4.81334 12.4002 5.03334C13.7068 6.78001 13.7068 9.22001 12.4002 10.9667C12.3002 11.1 12.1535 11.1667 12.0002 11.1667Z"></path>
                    </mask>
                    <path d="M12.0002 11.1667C11.8935 11.1667 11.7935 11.1333 11.7002 11.0667C11.4802 10.9 11.4335 10.5867 11.6002 10.3667C12.6468 8.97334 12.6468 7.02668 11.6002 5.63334C11.4335 5.41334 11.4802 5.10001 11.7002 4.93334C11.9202 4.76668 12.2335 4.81334 12.4002 5.03334C13.7068 6.78001 13.7068 9.22001 12.4002 10.9667C12.3002 11.1 12.1535 11.1667 12.0002 11.1667Z" fill="currentColor"></path>
                    <path d="M11.7002 11.0667L11.0963 11.8638L11.1075 11.8722L11.1189 11.8804L11.7002 11.0667ZM11.6002 10.3667L12.3973 10.9705L12.3997 10.9673L11.6002 10.3667ZM11.6002 5.63334L12.3997 5.03273L12.3973 5.02948L11.6002 5.63334ZM12.4002 5.03334L13.2009 4.43431L13.1973 4.42948L12.4002 5.03334ZM12.4002 10.9667L13.2002 11.5667L13.2009 11.5657L12.4002 10.9667ZM12.0002 10.1667C12.053 10.1667 12.1082 10.1753 12.1614 10.193C12.2139 10.2105 12.2541 10.2334 12.2814 10.2529L11.1189 11.8804C11.3684 12.0586 11.6691 12.1667 12.0002 12.1667V10.1667ZM12.304 10.2696C12.5142 10.4288 12.5717 10.7403 12.3973 10.9705L10.8031 9.76282C10.2954 10.433 10.4462 11.3712 11.0963 11.8638L12.304 10.2696ZM12.3997 10.9673C13.7137 9.21815 13.7137 6.78187 12.3997 5.03273L10.8006 6.23395C11.58 7.27148 11.58 8.72854 10.8006 9.76606L12.3997 10.9673ZM12.3973 5.02948C12.5717 5.2597 12.5142 5.57122 12.304 5.73043L11.0963 4.13625C10.4462 4.6288 10.2954 5.56698 10.8031 6.2372L12.3973 5.02948ZM12.304 5.73043C12.0738 5.90484 11.7623 5.84736 11.6031 5.6372L13.1973 4.42948C12.7047 3.77932 11.7665 3.62851 11.0963 4.13625L12.304 5.73043ZM11.5994 5.63236C12.6404 7.02387 12.6404 8.97614 11.5994 10.3677L13.2009 11.5657C14.7733 9.46388 14.7733 6.53614 13.2009 4.43432L11.5994 5.63236ZM11.6002 10.3667C11.6977 10.2366 11.8535 10.1667 12.0002 10.1667V12.1667C12.4535 12.1667 12.9026 11.9634 13.2002 11.5667L11.6002 10.3667Z" fill="currentColor" mask="url(#path-1-inside-1_587_1765)"></path>
                    <path d="M13.2199 12.8333C13.1132 12.8333 13.0132 12.8 12.9199 12.7333C12.6999 12.5667 12.6532 12.2533 12.8199 12.0333C14.5999 9.65999 14.5999 6.33999 12.8199 3.96666C12.6532 3.74666 12.6999 3.43332 12.9199 3.26666C13.1399 3.09999 13.4532 3.14666 13.6199 3.36666C15.6666 6.09332 15.6666 9.90666 13.6199 12.6333C13.5266 12.7667 13.3732 12.8333 13.2199 12.8333Z" fill="currentColor"></path>
                    <path d="M9.34683 2.51999C8.60016 2.10666 7.64683 2.21332 6.6735 2.81999L4.72683 4.03999C4.5935 4.11999 4.44016 4.16666 4.28683 4.16666H3.66683H3.3335C1.72016 4.16666 0.833496 5.05332 0.833496 6.66666V9.33332C0.833496 10.9467 1.72016 11.8333 3.3335 11.8333H3.66683H4.28683C4.44016 11.8333 4.5935 11.88 4.72683 11.96L6.6735 13.18C7.26016 13.5467 7.8335 13.7267 8.36683 13.7267C8.7135 13.7267 9.04683 13.6467 9.34683 13.48C10.0868 13.0667 10.5002 12.2067 10.5002 11.06V4.93999C10.5002 3.79332 10.0868 2.93332 9.34683 2.51999Z" fill="currentColor"></path>
                  </svg>
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <span class="text-sm font-semibold">{{ $data['extra_text'] }}</span>
                  @endif
                </div>
              </div>
              @if ($elements['image_2'])
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="relative z-10">
        <div class="flex justify-center mt-14">
          <div class="border border-(--b-button-text)/20 bg-(--b-accent)/30 rounded-lg shadow-md px-3 py-2 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewbox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="5" fill="currentColor"></circle></svg>
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-xs text-(--b-button-text)">{{ $data['extra_text_2'] }}</p>
            @endif
          </div>
        </div>
        <h1 class="text-center text-(--b-button-text) text-5xl lg:text-7xl font-bold font-heading mb-6 max-w-2xl mx-auto">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-center text-(--b-button-text) text-lg mb-10 max-w-xl mx-auto">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto h-16 inline-flex items-center justify-center text-center py-4 px-6 border shadow-sm text-sm font-semibold'])</div>
      </div>
    </div>
  </div>
</div>
