<x-app-layout>

<div class="p-6">

<h1 class="text-3xl font-bold mb-6">
    {{ $exam->title }} Report
</h1>

<table class="table-auto w-full border">

<tr class="bg-gray-200">

    <th class="border p-2">Student</th>
    <th class="border p-2">Correct</th>
    <th class="border p-2">Wrong</th>
    <th class="border p-2">Skipped</th>
    <th class="border p-2">Score</th>
    <th class="border p-2">Action</th>

</tr>

@foreach($attempts as $attempt)

@php

$correct = 0;
$wrong = 0;
$skipped = 0;

foreach($attempt->answers as $answer){

    if($answer->selected_answer == null){

        $skipped++;

    }elseif(
        $answer->selected_answer ==
        $answer->question->correct_answer
    ){

        $correct++;

    }else{

        $wrong++;
    }
}

@endphp

<tr>

    <td class="border p-2">
        {{ $attempt->user->name }}
    </td>

    <td class="border p-2">
        {{ $correct }}
    </td>

    <td class="border p-2">
        {{ $wrong }}
    </td>

    <td class="border p-2">
        {{ $skipped }}
    </td>

    <td class="border p-2">
        {{ $attempt->score }}
    </td>

    <td class="border p-2">

        <a href="{{ route('student.result', $attempt->id) }}"
           class="bg-blue-500 text-white px-3 py-1 rounded">

            View Result

        </a>

    </td>

</tr>

@endforeach

</table>

</div>

</x-app-layout>