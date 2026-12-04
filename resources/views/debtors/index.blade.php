
<x-layouts.app title="Debtors">

    <div class="flex flex-col gap-5" style="background-color: white; color: black;">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl" style="color: white;">
                Debtors
            </h1>

            <p class="mt-2 text-sm" style="color: black;">
                {{ number_format($debtors->total()) }} {{ Str::plural('debtor', $debtors->total()) }}
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full border-collapse text-left text-sm"
                style="background-color: black; color: black; border: 1px solid black;">

                <thead style="background-color: white; color: black;">
                    <tr>
                        <th class="border border-black px-5 py-3">ID</th>
                        <th class="border border-black px-5 py-3">Name</th>
                        <th class="border border-black px-5 py-3">Location</th>
                        <th class="border border-black px-5 py-3">Occupation</th>
                        <th class="border border-black px-5 py-3 text-right">Credit limit</th>
                        <th class="border border-black px-5 py-3">Action</th>
                    </tr>
                </thead>

                <tbody style="background-color: white; color: black;">

                    @forelse ($debtors as $debtor)

                        <tr style="background-color: white; color: black;">

                            <td class="border border-black px-5 py-3">
                                {{ $debtor->id }}
                            </td>

                            <td class="border border-black px-5 py-3">
                                {{ $debtor->lname }}, {{ $debtor->fname }}
                            </td>

                            <td class="border border-black px-5 py-3">
                                {{ $debtor->town }}, {{ $debtor->province }}
                            </td>

                            <td class="border border-black px-5 py-3">
                                {{ $debtor->occupation }}
                            </td>

                            <td class="border border-black px-5 py-3 text-right">
                                {{ number_format($debtor->credit_limit, 2) }}
                            </td>

                            <td class="border border-black px-5 py-3">
                                <a href="{{ route('debtors.show', $debtor) }}"
                                    style="color: blue;">
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="border border-black px-5 py-5 text-center">
                                No debtors to display.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $debtors->links() }}

    </div>

</x-layouts.app>
