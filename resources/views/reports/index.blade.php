<x-app-layout>

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">
        Exam Reports
    </h1>

    <!-- Select Box -->

    <select
        id="examSelect"
        class="border p-2 rounded mb-6"
    >

        <option value="">
            Select Exam
        </option>

        @foreach($exams as $exam)

            <option value="{{ $exam->id }}">

                {{ $exam->exam_name }}

            </option>

        @endforeach

    </select>

    <!-- Table -->

    <table class="w-full border">

        <thead>

            <tr class="bg-gray-200">

                <th class="border p-2">
                    Student Name
                </th>

                <th class="border p-2">
                    Total Correct Answers
                </th>

                <th class="border p-2">
                    Total Wrong Answers
                </th>

                <th class="border p-2">
                    Total Skipped
                </th>

                <th class="border p-2">
                    Score
                </th>
                <th class="border p-2">
                    Action
                </th>

            </tr>

        </thead>

        <tbody id="reportBody">

        </tbody>

    </table>

    <!-- LEADERBOARD -->

<h1 class="text-3xl font-bold mt-90 mb-6">

    Leaderboard (Per Exam)

</h1>

<table class="w-full border">

    <thead>

        <tr class="bg-gray-200">

            <th class="border p-2">
                Rank
            </th>

            <th class="border p-2">
                Student Name
            </th>

            <th class="border p-2">
                Score
            </th>

        </tr>

    </thead>

    <tbody id="leaderboardBody">

    </tbody>

</table>

</div>

<!-- AJAX -->

<script>

document.getElementById('examSelect')
.addEventListener('change', function () {
    document.getElementById('reportBody')
            .innerHTML = '';
             document.getElementById('leaderboardBody')
            .innerHTML = '';


    let examId = this.value;

    fetch('/reports/exam-data/' + examId)

    .then(response => response.json())

    .then(data => {

        let rows = '';

        data.forEach(attempt => {

            rows += `

                <tr>

                    <td class="border p-2">
                        ${attempt.user.name}
                    </td>

                    <td class="border p-2">
                        ${attempt.correct}
                    </td>

                    <td class="border p-2">
                        ${attempt.incorrect}
                    </td>

                    <td class="border p-2">
                        ${attempt.skip}
                    </td>

                    <td class="border p-2">
                        ${attempt.score}
                    </td>
                   <td class="border p-2">
                    <a href="/student-result/${attempt.id}"
                    class="inline-block bg-blue-600 hover:bg-blue-700 text-blue font-medium px-3 py-1 rounded shadow-sm transition-colors duration-200">
                        View Result
                    </a>
                </td>

                </tr>

            `;
        });

        document.getElementById('reportBody')
            .innerHTML = rows;
    });
      fetch('/reports/leaderboard/' + examId)

    .then(response => response.json())

    .then(data => {

        let leaders = '';

        data.forEach((student, index) => {

            leaders += `

                <tr>

                    <td class="border p-2">

                        ${index + 1}

                    </td>

                    <td class="border p-2">

                        ${student.user.name}

                    </td>

                    <td class="border p-2">

                        ${student.score}

                    </td>

                </tr>

            `;
        });

        document.getElementById('leaderboardBody')
            .innerHTML = leaders;
    });

});

</script>

</x-app-layout>