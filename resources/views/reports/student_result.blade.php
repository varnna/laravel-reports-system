<x-app-layout>

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">

        Student Detailed Report

    </h1>

    <!-- STUDENT INFO -->

    <div class="bg-white shadow rounded p-4 mb-6">

        <h2 class="text-xl font-bold mb-2">

            Student:
            {{ $attempt->user->name }}

        </h2>

        <p>
            Exam ID:
            {{ $attempt->exam_id }}
        </p>

        
    </div>

    <!-- SUMMARY -->

    <div class="bg-white shadow rounded p-4 mb-6">

        <h2 class="text-2xl font-bold mb-4">

            Summary

        </h2>

        <div class="bg-green-100 p-4 rounded flex justify-between">

    <h3 class="font-bold">
        Total Correct
    </h3>

    <p class="text-2xl">
        {{ $attempt->correct }}
    </p>

</div>

<div class="bg-red-100 p-4 rounded flex justify-between">

    <h3 class="font-bold">
        Total Wrong
    </h3>

    <p class="text-2xl">
        {{ $attempt->incorrect }}
    </p>

</div>

<div class="bg-yellow-100 p-4 rounded flex justify-between">

    <h3 class="font-bold">
        Total Skipped
    </h3>

    <p class="text-2xl">
        {{ $attempt->skip }}
    </p>

</div>

<div class="bg-blue-100 p-4 rounded flex justify-between">

    <h3 class="font-bold">
        Final Score
    </h3>

    <p class="text-2xl">
        {{ $attempt->score }}
    </p>

</div>

    </div>

    <!-- QUESTION WISE REPORT -->

    <div class="bg-white shadow rounded p-4">

        <h2 class="text-2xl font-bold mb-6">

            Question Wise Breakdown

        </h2>

        @foreach($attempt->answers as $index => $answer)

            @php

                $question = $answer->question;

                $options = json_decode($question->options, true);

                $correctAnswers = json_decode(
                    $question->correct_answers,
                    true
                );

                $submitted = json_decode(
                    $answer->answer_submitted,
                    true
                );

            @endphp

            <div class="border rounded p-4 mb-6">

                <!-- QUESTION -->

                <h3 class="font-bold text-lg mb-4">

 Question {{ $index + 1 }}
                </h3>
                <div class="mb-4">

    {!! $question->title !!}

</div>

                <!-- OPTIONS -->

                <div class="space-y-2">

                    @foreach($options as $key => $option)

                        @php

                            $optionNo = $key + 1;

                            $isCorrect = in_array(
                                (string)$optionNo,
                                $correctAnswers
                            );

                            $isSelected = in_array(
                                (string)$optionNo,
                                $submitted
                            );

                        @endphp

                        <div class="border p-3 rounded

                            @if($isCorrect)
                                bg-green-100
                            @endif

                            @if($isSelected && !$isCorrect)
                                bg-red-100
                            @endif
                        ">

                            <strong>
                                Option {{ $optionNo }} :
                            </strong>

                            {{ $option }}

                            @if($isCorrect)

                                <span class="text-green-700 font-bold">
                                    ✔ Correct Answer
                                </span>

                            @endif

                            @if($isSelected && !$isCorrect)

                                <span class="text-red-700 font-bold">
                                    ✘ Your Answer
                                </span>

                            @endif

                        </div>

                    @endforeach

                </div>

            </div>

        @endforeach

    </div>

</div>

</x-app-layout>