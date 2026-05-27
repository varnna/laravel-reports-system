<x-app-layout>

<div class="p-6">

<h1 class="text-3xl font-bold mb-6">
    Leaderboard
</h1>

<table class="table-auto w-full border">

<tr class="bg-gray-200">

    <th class="border p-2">Rank</th>
    <th class="border p-2">Student</th>
    <th class="border p-2">Score</th>

</tr>

@foreach($leaders as $key => $leader)

<tr>

    <td class="border p-2">
        {{ $key + 1 }}
    </td>

    <td class="border p-2">
        {{ $leader->user->name }}
    </td>

    <td class="border p-2">
        {{ $leader->score }}
    </td>

</tr>

@endforeach

</table>

</div>

</x-app-layout>