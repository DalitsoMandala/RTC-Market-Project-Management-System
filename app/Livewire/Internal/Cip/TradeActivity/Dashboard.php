<?php

namespace App\Livewire\Internal\Cip\TradeActivity;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class Dashboard extends Component
{
    use LivewireAlert;

    public string $financialYear = '2025/26';
    public array $availableYears = ['2023/24', '2024/25', '2025/26', '2026/27'];

    public function updatedFinancialYear(): void
    {
        $this->dispatch('charts-updated', chartData: $this->getChartData());
    }

    public function save()
    {
        try {
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function mount() {}

    public function render()
    {
        $activities = $this->getActivitiesData();
        $kpis = $this->calculateKpis($activities);

        return view('livewire.internal.cip.trade-activity.dashboard', [
            'activities' => $activities,
            'kpis' => $kpis,
            'totalEpas' => 4,
            'totalDistricts' => 2,
            'chartData' => $this->getChartData(),
        ]);
    }

    /**
     * Dataset containing only the first table's structure across all years.
     */
    protected function getAllData(): array
    {
        return [
            '2023/24' => [
                [
                    'title' => 'Planning of CIP activities under Trade programme',
                    'subtitle' => '4 EPAs in 2 districts',
                    'districts' => [
                        'Dedza' => [
                            ['epa' => 'Chafumbwa', 'sections' => 4, 'group' => 'Tiyamike Group', 'male' => 9, 'female' => 22, 'youth' => 9, 'disability' => 2, 'total' => 31],
                            ['epa' => 'Mayani', 'sections' => 3, 'group' => 'Kuyamba Seed Group', 'male' => 17, 'female' => 14, 'youth' => 11, 'disability' => 3, 'total' => 31],
                            ['epa' => 'Kanyama', 'sections' => 4, 'group' => 'Mtendere Club', 'male' => 11, 'female' => 10, 'youth' => 8, 'disability' => 2, 'total' => 21],
                        ],
                        'Mchinji' => [
                            ['epa' => 'Mlonyeni', 'sections' => 4, 'group' => 'Chikondi Group', 'male' => 7, 'female' => 13, 'youth' => 7, 'disability' => 1, 'total' => 20],
                        ],
                    ],
                ],
            ],
            '2024/25' => [
                [
                    'title' => 'Planning of CIP activities under Trade programme',
                    'subtitle' => '4 EPAs in 2 districts',
                    'districts' => [
                        'Dedza' => [
                            ['epa' => 'Chafumbwa', 'sections' => 4, 'group' => 'Tiyamike Group', 'male' => 6, 'female' => 13, 'youth' => 6, 'disability' => 1, 'total' => 19],
                            ['epa' => 'Mayani', 'sections' => 3, 'group' => 'Kuyamba Seed Group', 'male' => 10, 'female' => 17, 'youth' => 8, 'disability' => 1, 'total' => 27],
                            ['epa' => 'Kanyama', 'sections' => 4, 'group' => 'Umodzi Farmers', 'male' => 13, 'female' => 7, 'youth' => 5, 'disability' => 1, 'total' => 20],
                        ],
                        'Mchinji' => [
                            ['epa' => 'Mlonyeni', 'sections' => 3, 'group' => 'Tiyamike Group', 'male' => 5, 'female' => 15, 'youth' => 5, 'disability' => 1, 'total' => 20],
                        ],
                    ],
                ],
            ],
            '2025/26' => [
                [
                    'title' => 'Planning of CIP activities under Trade programme',
                    'subtitle' => '4 EPAs in 2 districts',
                    'districts' => [
                        'Dedza' => [
                            ['epa' => 'Chafumbwa', 'sections' => 4, 'group' => 'Mtendere Club', 'male' => 7, 'female' => 21, 'youth' => 9, 'disability' => 0, 'total' => 28],
                            ['epa' => 'Mayani', 'sections' => 4, 'group' => 'Mtendere Club', 'male' => 16, 'female' => 18, 'youth' => 7, 'disability' => 3, 'total' => 34],
                            ['epa' => 'Kanyama', 'sections' => 4, 'group' => 'Chitsime Club', 'male' => 14, 'female' => 18, 'youth' => 13, 'disability' => 1, 'total' => 32],
                        ],
                        'Mchinji' => [
                            ['epa' => 'Mlonyeni', 'sections' => 2, 'group' => 'Chikondi Group', 'male' => 14, 'female' => 16, 'youth' => 8, 'disability' => 2, 'total' => 30],
                        ],
                    ],
                ],
            ],
            '2026/27' => [
                [
                    'title' => 'Planning of CIP activities under Trade programme',
                    'subtitle' => '4 EPAs in 2 districts',
                    'districts' => [
                        'Dedza' => [
                            ['epa' => 'Chafumbwa', 'sections' => 3, 'group' => 'Umodzi Farmers', 'male' => 3, 'female' => 20, 'youth' => 5, 'disability' => 2, 'total' => 23],
                            ['epa' => 'Mayani', 'sections' => 3, 'group' => 'Chitsime Club', 'male' => 16, 'female' => 12, 'youth' => 9, 'disability' => 3, 'total' => 28],
                            ['epa' => 'Kanyama', 'sections' => 2, 'group' => 'Kuyamba Seed Group', 'male' => 9, 'female' => 12, 'youth' => 8, 'disability' => 0, 'total' => 21],
                        ],
                        'Mchinji' => [
                            ['epa' => 'Mlonyeni', 'sections' => 4, 'group' => 'Chikondi Group', 'male' => 9, 'female' => 5, 'youth' => 3, 'disability' => 2, 'total' => 14],
                        ],
                    ],
                ],
            ],
        ];
    }

    public function getActivitiesData(): array
    {
        $all = $this->getAllData();
        $rawActivities = $all[$this->financialYear] ?? [];

        foreach ($rawActivities as &$activity) {
            $activityTotal = 0;
            foreach ($activity['districts'] as $rows) {
                foreach ($rows as $row) {
                    $activityTotal += $row['total'];
                }
            }
            $activity['total'] = $activityTotal;
        }

        return $rawActivities;
    }

    public function calculateKpis(array $activities): array
    {
        $participants = 0;
        $male = 0;
        $women = 0;
        $youth = 0;
        $pwd = 0;

        foreach ($activities as $activity) {
            foreach ($activity['districts'] as $rows) {
                foreach ($rows as $row) {
                    $male += $row['male'];
                    $women += $row['female'];
                    $youth += $row['youth'];
                    $pwd += $row['disability'];
                    $participants += $row['total'];
                }
            }
        }

        $womenPct = $participants > 0 ? round(($women / $participants) * 100) : 0;

        return [
            'participants' => $participants,
            'male' => $male,
            'women' => $women,
            'women_pct' => $womenPct,
            'youth' => $youth,
            'pwd' => $pwd,
        ];
    }

    public function getChartData(): array
    {
        $activities = $this->getActivitiesData();
        $kpis = $this->calculateKpis($activities);

        $activityShortLabels = [];
        $activityTotals = [];
        $activityYouth = [];
        $activityPwd = [];

        foreach ($activities as $i => $act) {
            $activityShortLabels[] = 'Act ' . ($i + 1);
            $activityTotals[] = $act['total'];

            $actYouth = 0;
            $actPwd = 0;
            foreach ($act['districts'] as $rows) {
                foreach ($rows as $row) {
                    $actYouth += $row['youth'];
                    $actPwd += $row['disability'];
                }
            }
            $activityYouth[] = $actYouth;
            $activityPwd[] = $actPwd;
        }

        $epaTotalsMap = [];
        foreach ($activities as $act) {
            foreach ($act['districts'] as $rows) {
                foreach ($rows as $row) {
                    $epa = $row['epa'];
                    $epaTotalsMap[$epa] = ($epaTotalsMap[$epa] ?? 0) + $row['total'];
                }
            }
        }

        return [
            'activityShortLabels' => $activityShortLabels,
            'activityTotals' => $activityTotals,
            'activityYouth' => $activityYouth,
            'activityPwd' => $activityPwd,
            'femaleTotal' => $kpis['women'],
            'maleTotal' => $kpis['male'],
            'epaLabels' => array_keys($epaTotalsMap),
            'epaTotals' => array_values($epaTotalsMap),
        ];
    }
}
