<div class="overflow-x-clip">
  <div class="container px-4 mx-auto mb-20">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full xl:w-1/2 px-4 mb-20 xl:mb-0">
        <div class="max-w-xl mb-24 md:mb-32">
          <div class="inline-flex px-5 py-2 mb-8 items-center bg-(--b-background) rounded-full">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="uppercase text-sm font-medium tracking-tight">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="text-5xl sm:text-7xl md:text-8xl font-heading font-semibold text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
        <div class="flex flex-wrap -mx-4 -mb-20">
          <div class="w-full md:w-1/2 px-4 mb-20">
            <div class="max-w-2xs mx-auto">
              <div class="flex w-18 h-18 mb-10 items-center justify-center bg-(--b-background) rounded-full">
                <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.24961 31.9983C1.08857 31.9983 0.926211 31.9671 0.771541 31.9031C0.304529 31.7096 0 31.2539 0 30.7483L0.000687425 16.1509C-0.0981143 1.85857 17.2946 -5.40814 27.3707 4.72157C37.3399 14.8367 30.1423 32.0108 15.9241 31.9983C13.4055 31.9983 11.0012 31.4335 8.77804 30.3193C6.65371 29.2547 4.0818 29.684 2.37811 31.3877L2.13364 31.6322C1.89454 31.8713 1.57483 31.9983 1.24961 31.9983V31.9983ZM6.3285 27.2395C7.54224 27.2395 8.76329 27.5158 9.89804 28.0845C11.7738 29.0247 13.807 29.5005 15.9382 29.4985C27.8858 29.5161 34.0084 14.9217 25.5945 6.48044C17.0598 -2.0605 2.43848 4.05701 2.50035 16.1329C2.50035 16.1369 2.50041 16.1409 2.50041 16.1449L2.49985 28.2104C3.68422 27.5699 5.00183 27.2395 6.3285 27.2395V27.2395ZM12.2487 16C12.2487 16.8629 11.5492 17.5624 10.6863 17.5624C8.61393 17.48 8.6145 14.5197 10.6863 14.4377C11.5492 14.4377 12.2487 15.1372 12.2487 16ZM16.0607 14.4377C15.1979 14.4377 14.4984 15.1372 14.4984 16C14.5807 18.0724 17.5411 18.0719 17.6231 16C17.6231 15.1372 16.9236 14.4377 16.0607 14.4377ZM21.4352 14.4377C20.5723 14.4377 19.8728 15.1372 19.8728 16C19.9551 18.0724 22.9155 18.0719 22.9975 16C22.9975 15.1372 22.298 14.4377 21.4352 14.4377Z" fill="currentColor"></path>
                </svg>
              </div>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h4 class="text-3xl leading-10 font-heading font-semibold mb-14 text-(--b-heading)">{{ $data['subtitle'] }}</h4>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-lg">{{ $data['extra_text'] }}</p>
              @endif
            </div>
          </div>
          @foreach ($data['benefits'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-20">
            <div class="max-w-2xs mx-auto">
              <div class="flex w-18 h-18 mb-10 items-center justify-center bg-(--b-background) rounded-full">
                <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M24.4993 32H7.50122C3.36716 32 0.00390625 28.6367 0.00390625 24.5026V14.8781C0.00390625 10.7434 3.36779 7.37951 7.50253 7.37951H24.4994C28.6341 7.37951 31.998 10.7434 31.998 14.8781V24.5014C31.998 28.6362 28.6341 32 24.4993 32ZM7.50247 9.87905C4.74597 9.87905 2.50338 12.1216 2.50338 14.8781V24.5026C2.50338 27.2584 4.74541 29.5004 7.50115 29.5004H24.4993C27.2558 29.5004 29.4984 27.2578 29.4984 24.5013V14.8781C29.4984 12.1216 27.2558 9.87899 24.4993 9.87899H7.50247V9.87905ZM18.8754 27.0009H8.87721C6.80984 27.0009 5.1279 25.319 5.1279 23.2516V16.1279C5.1279 14.0605 6.80984 12.3786 8.87721 12.3786H18.8754C20.9427 12.3786 22.6247 14.0605 22.6247 16.1279V23.2516C22.6247 25.319 20.9427 27.0009 18.8754 27.0009ZM8.87721 14.8781C8.18809 14.8781 7.62744 15.4388 7.62744 16.1279V23.2516C7.62744 23.9407 8.18809 24.5014 8.87721 24.5014H18.8754C19.5645 24.5014 20.1251 23.9407 20.1251 23.2516V16.1279C20.1251 15.4388 19.5645 14.8781 18.8754 14.8781H8.87721ZM26.0616 16.8778C25.1988 16.8778 24.4993 16.1783 24.4993 15.3156C24.5816 13.2433 27.5418 13.2439 27.6238 15.3156C27.6238 16.1784 26.9243 16.8778 26.0616 16.8778ZM26.0616 21.8769C26.9243 21.8769 27.6238 21.1774 27.6238 20.3146C27.5415 18.2424 24.5813 18.243 24.4993 20.3146C24.4993 21.1775 25.1988 21.8769 26.0616 21.8769ZM18.6694 5.03057C18.6715 5.02838 18.6737 5.02613 18.6759 5.02395L21.5167 2.13142C22.0003 1.63894 21.9932 0.847713 21.5007 0.364052C21.0083 -0.119671 20.2169 -0.112423 19.7333 0.379987L16.8965 3.26858C16.4341 3.74874 15.6075 3.74756 15.1465 3.26571L12.2617 0.373113C11.0439 -0.754305 9.36812 0.918825 10.4919 2.13823L13.3765 5.03057C14.0831 5.73938 15.0233 6.12987 16.0229 6.12981C17.0228 6.12974 17.9627 5.73938 18.6694 5.03057Z" fill="currentColor"></path>
                </svg>
              </div>
              <h4 class="text-3xl leading-10 font-heading font-semibold mb-14 text-(--b-heading)">
                <span>{{ $item['title'] }}</span>
                <span class="block">{{ $item['text'] }}</span>
              </h4>
              <p class="text-lg">{{ $item['extra_text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['image'])
      <div class="w-full xl:w-1/2 px-4">
        <div class="xl:py-18">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full max-w-lg mx-auto rounded-4xl', 'placeholderClass' => 'w-full max-w-lg mx-auto rounded-4xl aspect-[4/3]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
