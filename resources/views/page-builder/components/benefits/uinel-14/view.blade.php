<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-6 text-9xl md:text-9xl xl:text-9xl font-heading font-medium text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-14 xl:mb-24 max-w-md text-xl font-heading font-medium">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap md:flex-nowrap items-center justify-center -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="hidden md:block shrink-0 w-auto px-4">
        <div class="flex items-center">
          <div class="shrink-0 text-center mr-8">
            <div class="h-32 w-44 flex items-center justify-center bg-(--b-accent)/30 rounded-t-3xl">
            </div>
            <div class="py-4 px-2 bg-(--b-accent) rounded-b-3xl">
              <span class="font-heading font-bold">{{ $item['title'] }}</span>
            </div>
          </div>
          <div>
            <h3 class="mb-4 text-lg font-heading font-medium text-(--b-heading)">{{ $item['text'] }}</h3>
            <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      <div class="hidden sm:block w-1/12 px-4">
        <span class="inline-block hover:text-(--b-text)">
          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.21015 10.4594C7.59661 10.8128 7.59661 11.3841 7.21015 11.7349C6.82369 12.0871 6.19929 12.0897 5.81282 11.7349L0.289847 6.63794C-0.0966174 6.28579 -0.0966173 5.71584 0.289847 5.36108L5.81282 0.264109C6.19785 -0.0880364 6.82369 -0.0880364 7.21015 0.264109C7.59662 0.617558 7.59662 1.18882 7.21015 1.53966L2.68073 6.00147L7.21015 10.4594Z" fill="currentColor"></path>
          </svg>
        </span>
      </div>
      <div class="hidden sm:block w-1/12 px-4 text-right">
        <span class="inline-block hover:text-(--b-text)">
          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.289849 1.54064C-0.0966146 1.18719 -0.0966145 0.615928 0.28985 0.265087C0.676314 -0.087058 1.30071 -0.0896662 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.0966159 11.3824 -0.0966159 10.8112 0.289848 10.4603L4.81927 5.99853L0.289849 1.54064Z" fill="currentColor"></path>
          </svg>
        </span>
      </div>
      <div class="sm:hidden w-full text-center mt-12">
        <span class="inline-block mr-4 hover:text-(--b-text)">
          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.21015 10.4594C7.59661 10.8128 7.59661 11.3841 7.21015 11.7349C6.82369 12.0871 6.19929 12.0897 5.81282 11.7349L0.289847 6.63794C-0.0966174 6.28579 -0.0966173 5.71584 0.289847 5.36108L5.81282 0.264109C6.19785 -0.0880364 6.82369 -0.0880364 7.21015 0.264109C7.59662 0.617558 7.59662 1.18882 7.21015 1.53966L2.68073 6.00147L7.21015 10.4594Z" fill="currentColor"></path>
          </svg>
        </span>
        <span class="inline-block hover:text-(--b-text)">
          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.289849 1.54064C-0.0966146 1.18719 -0.0966145 0.615928 0.28985 0.265087C0.676314 -0.087058 1.30071 -0.0896662 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.0966159 11.3824 -0.0966159 10.8112 0.289848 10.4603L4.81927 5.99853L0.289849 1.54064Z" fill="currentColor"></path>
          </svg>
        </span>
      </div>
    </div>
  </div>
</div>
