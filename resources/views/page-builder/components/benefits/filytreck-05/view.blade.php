<div class="overflow-x-clip relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="container mx-auto px-4 relative">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl text-(--b-heading) text-center font-bold">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-20 text-xl text-(--b-heading) font-medium text-center">{{ $data['subtitle'] }}</p>
        @endif
        <div class="lg:hidden flex flex-wrap justify-center mb-8">
            <div class="w-auto p-4">
                <span class="flex items-center justify-center w-14 h-14 bg-(--b-heading)/10 focus:ring-3 focus:ring-(--b-background)/20 rounded-full transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                        <path d="M7.31536 13.7141C7.40574 13.6211 7.47747 13.5105 7.52643 13.3886C7.57538 13.2667 7.60059 13.1359 7.60059 13.0039C7.60059 12.8718 7.57538 12.7411 7.52643 12.6192C7.47747 12.4973 7.40574 12.3867 7.31536 12.2937L4.14286 9.00276L13.7857 9.00276C14.0415 9.00276 14.2867 8.89738 14.4676 8.70979C14.6484 8.5222 14.75 8.26777 14.75 8.00248C14.75 7.73719 14.6484 7.48277 14.4676 7.29518C14.2867 7.10759 14.0415 7.0022 13.7857 7.0022L4.14286 7.0022L7.31536 3.71127C7.40574 3.61828 7.47747 3.50765 7.52643 3.38576C7.57539 3.26387 7.60059 3.13312 7.60059 3.00107C7.60059 2.86903 7.57539 2.73828 7.52643 2.61639C7.47747 2.4945 7.40574 2.38386 7.31536 2.29087C7.13469 2.10457 6.89029 2 6.63553 2C6.38078 2 6.13638 2.10457 5.95571 2.29087L1.81893 6.59209C1.45675 6.96554 1.25215 7.47276 1.25 8.00248C1.25469 8.52874 1.4591 9.03187 1.81893 9.40288L5.95571 13.7041C6.13511 13.8917 6.37879 13.9981 6.63355 14C6.8883 14.0018 7.13341 13.8991 7.31536 13.7141Z" fill="white"></path>
                    </svg>
                </span>
            </div>
            <div class="w-auto p-4">
                <span class="flex items-center justify-center w-14 h-14 bg-(--b-heading)/10 focus:ring-3 focus:ring-(--b-background)/20 rounded-full transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                        <path d="M8.68464 2.28591C8.59426 2.3789 8.52253 2.48953 8.47357 2.61142C8.42461 2.73332 8.39941 2.86406 8.39941 2.99611C8.39941 3.12816 8.42461 3.2589 8.47357 3.38079C8.52253 3.50269 8.59426 3.61332 8.68464 3.70631L11.8571 6.99723L2.21429 6.99724C1.95854 6.99724 1.71327 7.10262 1.53243 7.29021C1.35159 7.4778 1.25 7.73223 1.25 7.99752C1.25 8.26281 1.35159 8.51723 1.53243 8.70482C1.71327 8.89241 1.95854 8.9978 2.21429 8.9978L11.8571 8.9978L8.68464 12.2887C8.59426 12.3817 8.52253 12.4923 8.47357 12.6142C8.42461 12.7361 8.39941 12.8669 8.39941 12.9989C8.39941 13.131 8.42461 13.2617 8.47357 13.3836C8.52253 13.5055 8.59426 13.6161 8.68464 13.7091C8.86531 13.8954 9.10971 14 9.36447 14C9.61922 14 9.86362 13.8954 10.0443 13.7091L14.1811 9.40791C14.5432 9.03446 14.7478 8.52724 14.75 7.99752C14.7453 7.47126 14.5409 6.96812 14.1811 6.59712L10.0443 2.29591C9.86489 2.10827 9.62121 2.0019 9.36645 2.00002C9.1117 1.99815 8.86659 2.10093 8.68464 2.28591Z" fill="white"></path>
                    </svg>
                </span>
            </div>
        </div>
        <div class="flex items-center">
            <div class="hidden lg:block w-auto pr-28">
                <span class="flex items-center justify-center w-14 h-14 bg-(--b-heading)/10 hover:bg-(--b-accent) focus:ring-3 focus:ring-(--b-background)/20 rounded-full transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                        <path d="M7.31536 13.7141C7.40574 13.6211 7.47747 13.5105 7.52643 13.3886C7.57538 13.2667 7.60059 13.1359 7.60059 13.0039C7.60059 12.8718 7.57538 12.7411 7.52643 12.6192C7.47747 12.4973 7.40574 12.3867 7.31536 12.2937L4.14286 9.00276L13.7857 9.00276C14.0415 9.00276 14.2867 8.89738 14.4676 8.70979C14.6484 8.5222 14.75 8.26777 14.75 8.00248C14.75 7.73719 14.6484 7.48277 14.4676 7.29518C14.2867 7.10759 14.0415 7.0022 13.7857 7.0022L4.14286 7.0022L7.31536 3.71127C7.40574 3.61828 7.47747 3.50765 7.52643 3.38576C7.57539 3.26387 7.60059 3.13312 7.60059 3.00107C7.60059 2.86903 7.57539 2.73828 7.52643 2.61639C7.47747 2.4945 7.40574 2.38386 7.31536 2.29087C7.13469 2.10457 6.89029 2 6.63553 2C6.38078 2 6.13638 2.10457 5.95571 2.29087L1.81893 6.59209C1.45675 6.96554 1.25215 7.47276 1.25 8.00248C1.25469 8.52874 1.4591 9.03187 1.81893 9.40288L5.95571 13.7041C6.13511 13.8917 6.37879 13.9981 6.63355 14C6.8883 14.0018 7.13341 13.8991 7.31536 13.7141Z" fill="white"></path>
                    </svg>
                </span>
            </div>
            <div class="overflow-hidden">
                <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['benefits'] as $item)
                    <div class="shrink-0 max-w-full px-6 snap-start">
                        <div class="flex flex-wrap -m-6">
                            <div class="w-full lg:w-1/2 p-6">
                                <div class="py-14 px-10 flex flex-col justify-between items-center h-full text-center bg-(--b-heading)/20 border border-(--b-background)/20 rounded-3xl">
                                    <div class="w-full">
                                        <div class="mb-6 flex items-center justify-center mx-auto h-14 py-4 px-7 bg-(--b-accent) rounded-full">
                                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                                        </div>
                                        <h3 class="font-heading mb-7 text-2xl text-(--b-background)/50 font-bold leading-snug">{{ $item['title'] }}</h3>
                                        <p class="mb-10 text-lg font-medium text-(--b-background)/50 leading-relaxed">{{ $item['text'] }}</p>
                                    </div>
                                    @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-14 p-8 px-10 font-semibold'])
                                </div>
                            </div>
                            <div class="w-full lg:w-1/2 p-6">
                                <div class="py-14 px-10 flex flex-col justify-between items-center h-full text-center bg-(--b-heading)/20 border border-(--b-background)/20 rounded-3xl">
                                    <div class="w-full">
                                        <div class="mb-6 flex items-center justify-center mx-auto h-14 py-4 px-7 bg-(--b-accent) rounded-full">
                                            @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                                        </div>
                                        <h3 class="font-heading mb-7 text-2xl text-(--b-background)/50 font-bold leading-snug">{{ $item['extra_text'] }}</h3>
                                        <p class="mb-10 text-lg font-medium text-(--b-background)/50 leading-relaxed">{{ $item['extra_text_2'] }}</p>
                                    </div>
                                    @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-14 p-8 px-10 font-semibold'])
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
            <div class="hidden lg:block w-auto pl-28">
                <span class="flex items-center justify-center w-14 h-14 bg-(--b-heading)/10 hover:bg-(--b-accent) focus:ring-3 focus:ring-(--b-background)/20 rounded-full transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                        <path d="M8.68464 2.28591C8.59426 2.3789 8.52253 2.48953 8.47357 2.61142C8.42461 2.73332 8.39941 2.86406 8.39941 2.99611C8.39941 3.12816 8.42461 3.2589 8.47357 3.38079C8.52253 3.50269 8.59426 3.61332 8.68464 3.70631L11.8571 6.99723L2.21429 6.99724C1.95854 6.99724 1.71327 7.10262 1.53243 7.29021C1.35159 7.4778 1.25 7.73223 1.25 7.99752C1.25 8.26281 1.35159 8.51723 1.53243 8.70482C1.71327 8.89241 1.95854 8.9978 2.21429 8.9978L11.8571 8.9978L8.68464 12.2887C8.59426 12.3817 8.52253 12.4923 8.47357 12.6142C8.42461 12.7361 8.39941 12.8669 8.39941 12.9989C8.39941 13.131 8.42461 13.2617 8.47357 13.3836C8.52253 13.5055 8.59426 13.6161 8.68464 13.7091C8.86531 13.8954 9.10971 14 9.36447 14C9.61922 14 9.86362 13.8954 10.0443 13.7091L14.1811 9.40791C14.5432 9.03446 14.7478 8.52724 14.75 7.99752C14.7453 7.47126 14.5409 6.96812 14.1811 6.59712L10.0443 2.29591C9.86489 2.10827 9.62121 2.0019 9.36645 2.00002C9.1117 1.99815 8.86659 2.10093 8.68464 2.28591Z" fill="white"></path>
                    </svg>
                </span>
            </div>
        </div>
    </div>
</div>
