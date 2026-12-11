<div class="overflow-hidden overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="mb-20 max-w-6xl">
            <h2 class="mb-10 font-heading text-4xl md:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-xl text-(--b-text) font-medium max-w-2xl leading-relaxed">{{ $data['subtitle'] }}</p>
            @endif
        </div>
        <div class="flex -m-7 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            <div class="shrink-0 max-w-md w-full p-7 snap-start">
                <div class="relative py-14 px-12 h-full bg-(--b-background) rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <div class="mb-10">
                            <div class="mb-6 flex items-center justify-center w-14 h-14 bg-(--b-accent) rounded-xl">
                                <svg class="h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                    <path d="M20.494 7.96787L10.954 0.967865C10.2089 0.42225 9.32722 0.0936595 8.40677 0.0185285C7.48631 -0.0566025 6.56302 0.124662 5.7393 0.542223C4.91557 0.959783 4.22358 1.59732 3.74006 2.38415C3.25654 3.17098 3.00039 4.07635 3 4.99987V18.9999C3.00016 19.9238 3.25633 20.8296 3.74007 21.6168C4.22382 22.404 4.91621 23.0417 5.74042 23.4593C6.56463 23.8768 7.48841 24.0578 8.40925 23.9822C9.33008 23.9066 10.212 23.5773 10.957 23.0309L20.497 16.0309C21.1303 15.5665 21.6452 14.9594 22.0002 14.2589C22.3552 13.5584 22.5401 12.7842 22.5401 11.9989C22.5401 11.2136 22.3552 10.4393 22.0002 9.73881C21.6452 9.03831 21.1303 8.43127 20.497 7.96687L20.494 7.96787ZM19.31 14.4179L9.77 21.4179C9.32302 21.7445 8.79437 21.9411 8.24257 21.9858C7.69078 22.0306 7.13736 21.9218 6.64357 21.6715C6.14978 21.4212 5.73488 21.0391 5.4448 20.5676C5.15472 20.0961 5.00078 19.5535 5 18.9999V4.99987C4.99445 4.44521 5.1455 3.90025 5.43578 3.42759C5.72606 2.95493 6.1438 2.57376 6.641 2.32787C7.06389 2.11276 7.53154 2.00038 8.006 1.99987C8.64189 2.00229 9.26022 2.20875 9.77 2.58887L19.31 9.58887C19.6895 9.86756 19.9981 10.2317 20.2107 10.6517C20.4234 11.0718 20.5343 11.536 20.5343 12.0069C20.5343 12.4777 20.4234 12.9419 20.2107 13.362C19.9981 13.7821 19.6895 14.1462 19.31 14.4249V14.4179Z" fill="white"></path>
                                </svg>
                            </div>
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <h3 class="font-heading text-2xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
                            @endif
                        </div>
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="font-medium text-(--b-text) leading-relaxed">{{ $data['extra_text_2'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @foreach ($data['questions'] as $item)
            <div class="shrink-0 max-w-md w-full p-7 snap-start">
                <div class="relative py-14 px-12 h-full bg-(--b-background) rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <div class="mb-10">
                            <div class="mb-6 flex items-center justify-center w-14 h-14 bg-(--b-accent) rounded-xl">
                                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                            </div>
                            <h3 class="font-heading text-2xl font-bold text-(--b-heading)">{{ $item['question'] }}</h3>
                        </div>
                        <p class="font-medium text-(--b-text) leading-relaxed">{{ $item['answer'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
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
