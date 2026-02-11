<x-filament-panels::page>
    <div
        class="rounded-xl bg-white dark:bg-gray-900 shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div
            class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-800">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Active Ad Campaigns (UTM)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-500 dark:text-gray-400">Campaign Name</th>
                        <th class="px-6 py-4 font-semibold text-gray-500 dark:text-gray-400">Leads Generated</th>
                        <th class="px-6 py-4 font-semibold text-gray-500 dark:text-gray-400">Budget</th>
                        <th class="px-6 py-4 font-semibold text-gray-500 dark:text-gray-400">Conv. Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($this->campaigns as $campaign)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="size-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                                        <x-heroicon-o-megaphone class="w-4 h-4" />
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $campaign->utm_campaign }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white font-medium">
                                {{ $campaign->lead_count }}
                            </td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                - <!-- Budget tracking not implemented -->
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 h-1.5 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                        <div class="h-full bg-primary-600 w-[50%] rounded-full"></div>
                                    </div>
                                    <!-- Calculation would go here -->
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-6 py-4" colspan="4">
                                <p class="text-center text-gray-500">No campaigns found (Leads with utm_campaign)</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>