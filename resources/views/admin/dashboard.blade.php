<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Admin Dashboard</h2>
    </x-slot>

    <div class="p-6 space-y-8">

        <!-- Charts Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Bar Chart -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold mb-4">Total Credit Applied Per Day</h3>
                <canvas id="creditChart"></canvas>
            </div>

            <!-- Pie Chart -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold mb-4">Applications by Status</h3>
                <canvas id="statusChart" class="max-h-64 mx-auto"></canvas>
            </div>
        </div>

    </div>

        <!-- keep your HTML for charts + tables here -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Credit per day
        const creditCtx = document.getElementById('creditChart').getContext('2d');
        new Chart(creditCtx, {
            type: 'bar',
            data: {
                labels: @json($creditPerDay->pluck('date')),
                datasets: [{
                    label: 'Total Credit',
                    data: @json($creditPerDay->pluck('total')),
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                }]
            }
        });

        // Applications by status
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: @json($statusCounts->keys()),
                datasets: [{
                    data: @json($statusCounts->values()),
                    backgroundColor: ['#ef4444', '#22c55e', '#facc15'],
                }]
            }
        });
    </script>
    
        <!-- Users Table -->
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-bold mb-4">Registered Users</h3>
            <table class="min-w-full border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">First Name</th>
                        <th class="border px-4 py-2">Second Name</th>
                        <th class="border px-4 py-2">Email</th>
                        <th class="border px-4 py-2">Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="border px-4 py-2">{{ $user->first_name}}</td>
                            <td class="border px-4 py-2">{{ $user->second_name }}</td>
                            <td class="border px-4 py-2 text-center">{{ $user->email }}</td>
                            <td class="border px-4 py-2 text-center">{{ $user->created_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Loan Applications Table -->
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-bold mb-4">Credit Applications Data</h3>
            <table class="min-w-full border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">ID</th>
                        <th class="border px-4 py-2">Applicant</th>
                        <th class="border px-4 py-2">Amount</th>
                        <th class="border px-4 py-2">Submitted At</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $app)
                        <tr>
                            <td class="border px-4 py-2">{{ $app->id }}</td>
                            <td class="border px-4 py-2">{{ $app->legal_name }}</td>
                            <td class="border px-4 py-2">{{ $app->credit_amount }}</td>
                            <td class="border px-4 py-2">{{ $app->created_at }}</td>
                            <td class="border px-4 py-2">
                                @if ($app->status == 'Approved')
                                    <span class="bg-green-200 text-green-800 px-2 py-1 rounded">Approved</span>
                                @elseif ($app->status == 'Rejected')
                                    <span class="bg-red-200 text-red-800 px-2 py-1 rounded">Rejected</span>
                                @else
                                    <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded">Under Review</span>
                                @endif
                            </td>
                            <td class="border px-4 py-2 text-center">
                                <!-- Green Details Button -->
                                <button 
                                    onclick='openModal(@json($app))' 
                                    class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                    Details
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <!-- Details Modal -->
    <div id="detailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-11/12 md:w-3/4 shadow-lg max-h-[90vh] overflow-y-auto">
            <h2 class="text-xl font-bold mb-4">Application Details</h2>
            <div id="modalContent" class="space-y-2">
                <!-- Filled by JS -->
            </div>
            <div class="mt-4 text-right">
                <button onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Script -->
    <script>
        function openModal(app) {
            let content = '';
            for (const [key, value] of Object.entries(app)) {
                content += `<p><strong>${key}:</strong> ${value ?? '-'}</p>`;
            }
            document.getElementById('modalContent').innerHTML = content;
            document.getElementById('detailsModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('detailsModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
