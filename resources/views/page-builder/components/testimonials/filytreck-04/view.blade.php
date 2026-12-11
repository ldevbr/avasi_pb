<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="mb-24 font-heading text-4xl md:text-5xl text-center font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="max-w-6xl mx-auto">
            <div class="py-16 px-10 md:px-20 bg-(--b-surface) rounded-3xl">
                <div class="mb-12 p-2.5 pr-5 bg-(--b-background) rounded-4xl">
                    <div class="flex flex-wrap items-center -m-2.5">
                        @if ($elements['image'])
                        <div class="w-auto p-2.5">
                            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-16', 'placeholderClass' => 'h-16 w-full'])
                        </div>
                        @endif
                        <div class="flex-1 p-2.5">
                            @if ($elements['subtitle'] && filled($data['subtitle']))
                            <h3 class="font-heading text-lg font-medium text-(--b-heading)">{{ $data['subtitle'] }}</h3>
                            @endif
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <span class="text-sm text-(--b-accent) font-medium">{{ $data['extra_text'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="overflow-hidden">
                    <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        @foreach ($data['testimonials'] as $item)
                        <div class="shrink-0 w-full px-4 snap-start">
                            <p class="mb-12 text-3xl font-light leading-tight">{{ $item['quote'] }}</p>
                        </div>
                        @endforeach
                        </div>
                </div>
                <div class="flex flex-wrap items-center -m-7">
                    <div class="w-full md:flex-1 p-7">
                        <div class="relative bg-(--b-background) overflow-hidden rounded-full">
                        </div>
                    </div>
                    <div class="w-full md:w-auto p-7">
                        <div class="flex flex-wrap justify-center md:justify-end">
                            <div class="w-auto p-2">
                                <span class="flex items-center justify-center w-14 h-14 text-(--b-text) hover:text-(--b-background) focus:text-(--b-background) bg-(--b-background) hover:bg-(--b-accent) focus:bg-(--b-accent) focus:ring-3 focus:ring-(--b-accent)/30 rounded-full transition duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                                        <path d="M7.31536 13.7141C7.40574 13.6211 7.47747 13.5105 7.52643 13.3886C7.57538 13.2667 7.60059 13.1359 7.60059 13.0039C7.60059 12.8718 7.57538 12.7411 7.52643 12.6192C7.47747 12.4973 7.40574 12.3867 7.31536 12.2937L4.14286 9.00276L13.7857 9.00276C14.0415 9.00276 14.2867 8.89738 14.4676 8.70979C14.6484 8.5222 14.75 8.26777 14.75 8.00248C14.75 7.73719 14.6484 7.48277 14.4676 7.29518C14.2867 7.10759 14.0415 7.0022 13.7857 7.0022L4.14286 7.0022L7.31536 3.71127C7.40574 3.61828 7.47747 3.50765 7.52643 3.38576C7.57539 3.26387 7.60059 3.13312 7.60059 3.00107C7.60059 2.86903 7.57539 2.73828 7.52643 2.61639C7.47747 2.4945 7.40574 2.38386 7.31536 2.29087C7.13469 2.10457 6.89029 2 6.63553 2C6.38078 2 6.13638 2.10457 5.95571 2.29087L1.81893 6.59209C1.45675 6.96554 1.25215 7.47276 1.25 8.00248C1.25469 8.52874 1.4591 9.03187 1.81893 9.40288L5.95571 13.7041C6.13511 13.8917 6.37879 13.9981 6.63355 14C6.8883 14.0018 7.13341 13.8991 7.31536 13.7141Z" fill="currentColor"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="w-auto p-2">
                                <span class="flex items-center justify-center w-14 h-14 text-(--b-button-text) hover:text-(--b-button-text) focus:text-(--b-button-text) bg-(--b-accent) hover:bg-(--b-accent) focus:bg-(--b-accent) focus:ring-3 focus:ring-(--b-button-text)/20 rounded-full transition duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                                        <path d="M8.68464 2.28591C8.59426 2.3789 8.52253 2.48953 8.47357 2.61142C8.42461 2.73332 8.39941 2.86406 8.39941 2.99611C8.39941 3.12816 8.42461 3.2589 8.47357 3.38079C8.52253 3.50269 8.59426 3.61332 8.68464 3.70631L11.8571 6.99723L2.21429 6.99724C1.95854 6.99724 1.71327 7.10262 1.53243 7.29021C1.35159 7.4778 1.25 7.73223 1.25 7.99752C1.25 8.26281 1.35159 8.51723 1.53243 8.70482C1.71327 8.89241 1.95854 8.9978 2.21429 8.9978L11.8571 8.9978L8.68464 12.2887C8.59426 12.3817 8.52253 12.4923 8.47357 12.6142C8.42461 12.7361 8.39941 12.8669 8.39941 12.9989C8.39941 13.131 8.42461 13.2617 8.47357 13.3836C8.52253 13.5055 8.59426 13.6161 8.68464 13.7091C8.86531 13.8954 9.10971 14 9.36447 14C9.61922 14 9.86362 13.8954 10.0443 13.7091L14.1811 9.40791C14.5432 9.03446 14.7478 8.52724 14.75 7.99752C14.7453 7.47126 14.5409 6.96812 14.1811 6.59712L10.0443 2.29591C9.86489 2.10827 9.62121 2.0019 9.36645 2.00002C9.1117 1.99815 8.86659 2.10093 8.68464 2.28591Z" fill="currentColor"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
