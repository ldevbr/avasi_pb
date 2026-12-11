<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-end -mx-4">
      <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8 xl:mb-0">
        <span class="max-w-sm mx-auto flex flex-col pt-12 px-12 bg-(--b-background) rounded-md">
          <h5 class="font-heading text-xl mb-14 text-(--b-heading)">{{ $data['title'] }}</h5>
          <div class="text-right mt-auto pb-10">
            <span class="inline-block">
              <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="black"></path>
              </svg>
            </span>
          </div>
        </span>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8 xl:mb-0">
        <span class="max-w-sm mx-auto flex flex-col pt-12 px-12 bg-(--b-background) rounded-md">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h5 class="max-w-xs 3xl:pr-10 font-heading text-xl mb-8 text-(--b-heading)">{{ $data['subtitle'] }}</h5>
          @endif
          <div class="text-right mt-auto pb-10">
            <span class="inline-block">
              <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="black"></path>
              </svg>
            </span>
          </div>
        </span>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8 md:mb-0">
        <span class="max-w-sm mx-auto flex flex-col pt-12 px-12 bg-(--b-background) rounded-md">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h5 class="max-w-xs 3xl:pr-10 font-heading text-xl mb-8 text-(--b-heading)">{{ $data['extra_text'] }}</h5>
          @endif
          <div class="text-right mt-auto pb-10">
            <span class="inline-block">
              <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="black"></path>
              </svg>
            </span>
          </div>
        </span>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 px-4">
        <span class="max-w-sm mx-auto flex flex-col pt-12 px-12 bg-(--b-background) rounded-md">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h5 class="max-w-xs 3xl:pr-10 font-heading text-xl mb-8 text-(--b-heading)">{{ $data['extra_text_2'] }}</h5>
          @endif
          <div class="text-right mt-auto pb-10">
            <span class="inline-block">
              <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="black"></path>
              </svg>
            </span>
          </div>
        </span>
      </div>
    </div>
  </div>
</div>
