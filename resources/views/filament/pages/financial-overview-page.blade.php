<x-filament-panels::page>
    {{-- Load Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <div style="display: flex; flex-direction: column; gap: 2rem;">

        {{-- Page Heading --}}
        <div style="display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <div>
                <h1 style="font-size: 1.875rem; font-weight: 900; color: #0d1b12; letter-spacing: -0.033em; line-height: 1.2;">Финансовый обзор</h1>
                <p style="color: #4c9a66; font-size: 0.875rem; margin-top: 0.25rem;">Управление счетами, мониторинг выручки и контроль задолженностей • {{ now()->translatedFormat('F Y') }}</p>
            </div>
            <div style="display: flex; gap: 0.75rem;">
                <a href="{{ route('filament.admin.resources.monthly-charges.index') }}"
                   style="display: inline-flex; align-items: center; gap: 0.5rem; height: 2.5rem; padding: 0 1rem; border-radius: 0.5rem; background: white; border: 1px solid #e7f3eb; color: #0d1b12; font-size: 0.875rem; font-weight: 700; text-decoration: none;">
                    <span class="material-symbols-outlined" style="font-size: 20px;">list_alt</span>
                    Все счета
                </a>
                <button wire:click="$set('showGenerateModal', true)"
                        style="display: inline-flex; align-items: center; gap: 0.5rem; height: 2.5rem; padding: 0 1rem; border-radius: 0.5rem; background: #13ec5b; color: #102216; font-size: 0.875rem; font-weight: 700; border: none; cursor: pointer; box-shadow: 0 1px 3px rgba(19,236,91,0.3);">
                    <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
                    Сформировать счета
                </button>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;">
            {{-- Expected Revenue --}}
            <div style="display: flex; flex-direction: column; gap: 0.5rem; border-radius: 0.75rem; padding: 1.5rem; background: white; border: 1px solid #e7f3eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <span style="color: #4c9a66; font-size: 0.875rem; font-weight: 500;">Ожидаемый доход</span>
                    <span class="material-symbols-outlined" style="color: #13ec5b; background: rgba(19,236,91,0.1); padding: 4px; border-radius: 6px; font-size: 20px;">show_chart</span>
                </div>
                <span style="color: #0d1b12; font-size: 1.5rem; font-weight: 700; line-height: 1.2;">{{ number_format($this->expectedRevenue, 0, ',', ' ') }} ₽</span>
                <span style="color: #4c9a66; font-size: 0.875rem; display: flex; align-items: center; gap: 0.25rem;">
                    <span class="material-symbols-outlined" style="font-size: 16px;">group</span>
                    {{ $this->activeChildrenCount }} активных детей
                </span>
            </div>

            {{-- Received --}}
            <div style="display: flex; flex-direction: column; gap: 0.5rem; border-radius: 0.75rem; padding: 1.5rem; background: white; border: 1px solid #e7f3eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <span style="color: #4c9a66; font-size: 0.875rem; font-weight: 500;">Получено</span>
                    <span class="material-symbols-outlined" style="color: #3b82f6; background: rgba(59,130,246,0.1); padding: 4px; border-radius: 6px; font-size: 20px;">check_circle</span>
                </div>
                <span style="color: #0d1b12; font-size: 1.5rem; font-weight: 700; line-height: 1.2;">{{ number_format($this->totalRevenue, 0, ',', ' ') }} ₽</span>
                <span style="color: #4c9a66; font-size: 0.875rem;">{{ $this->paidCount }} оплаченных счетов</span>
            </div>

            {{-- Pending --}}
            <div style="display: flex; flex-direction: column; gap: 0.5rem; border-radius: 0.75rem; padding: 1.5rem; background: white; border: 1px solid #e7f3eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <span style="color: #4c9a66; font-size: 0.875rem; font-weight: 500;">Ожидает оплаты</span>
                    <span class="material-symbols-outlined" style="color: #f59e0b; background: rgba(245,158,11,0.1); padding: 4px; border-radius: 6px; font-size: 20px;">pending</span>
                </div>
                <span style="color: #0d1b12; font-size: 1.5rem; font-weight: 700; line-height: 1.2;">{{ number_format($this->outstanding, 0, ',', ' ') }} ₽</span>
                <span style="color: #f59e0b; font-size: 0.875rem;">в ожидании</span>
            </div>

            {{-- Overdue --}}
            <div style="display: flex; flex-direction: column; gap: 0.5rem; border-radius: 0.75rem; padding: 1.5rem; background: white; border: 1px solid #e7f3eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <span style="color: #4c9a66; font-size: 0.875rem; font-weight: 500;">Просрочено</span>
                    <span class="material-symbols-outlined" style="color: #ef4444; background: rgba(239,68,68,0.1); padding: 4px; border-radius: 6px; font-size: 20px;">warning</span>
                </div>
                <span style="color: #0d1b12; font-size: 1.5rem; font-weight: 700; line-height: 1.2;">{{ $this->overdueCount }}</span>
                <span style="color: #4c9a66; font-size: 0.875rem;">просроченных счетов</span>
            </div>
        </div>

        {{-- Chart + Active Students Side by Side --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">

            {{-- Revenue Chart --}}
            <div style="border-radius: 0.75rem; background: white; border: 1px solid #e7f3eb; padding: 1.5rem; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h2 style="color: #0d1b12; font-size: 1.125rem; font-weight: 700;">Динамика выручки</h2>
                    <div style="display: flex; align-items: center; gap: 1rem; font-size: 0.75rem;">
                        <span style="display: flex; align-items: center; gap: 0.25rem; color: #4c9a66;"><span style="display: inline-block; width: 10px; height: 10px; border-radius: 2px; background: #13ec5b;"></span> Оплачено</span>
                        <span style="display: flex; align-items: center; gap: 0.25rem; color: #4c9a66;"><span style="display: inline-block; width: 10px; height: 10px; border-radius: 2px; background: rgba(19,236,91,0.25);"></span> Ожидает</span>
                    </div>
                </div>
                @php
                    $chartData = $this->monthlyChartData;
                    $allValues = array_map(fn($d) => $d['paid'] + $d['pending'], $chartData);
                    $maxVal = max($allValues) ?: 1;
                    $hasData = $maxVal > 1;
                @endphp
                <div style="position: relative; height: 220px; width: 100%; display: flex; align-items: flex-end; justify-content: space-between; gap: 0.75rem; padding: 0 0.5rem;">
                    @foreach($chartData as $bar)
                        @php
                            $total = $bar['paid'] + $bar['pending'];
                            $pct = $hasData ? ($total / $maxVal * 100) : 0;
                            $paidPct = $hasData && $total > 0 ? ($bar['paid'] / $total * 100) : 100;
                        @endphp
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 0.25rem; height: 100%; justify-content: flex-end;">
                            @if($total > 0)
                                <span style="font-size: 0.75rem; font-weight: 500; color: #4c9a66;">{{ number_format($total / 1000, 0) }}K</span>
                            @endif
                            <div style="width: 100%; border-radius: 4px 4px 0 0; overflow: hidden; height: {{ max($pct, 5) }}%; display: flex; flex-direction: column;">
                                @if($bar['pending'] > 0)
                                    <div style="flex: {{ 100 - $paidPct }}; background: rgba(19,236,91,0.25);"></div>
                                @endif
                                <div style="flex: {{ $paidPct }}; background: {{ $hasData ? '#13ec5b' : 'rgba(19,236,91,0.2)' }};"></div>
                            </div>
                            <span style="font-size: 0.75rem; color: #4c9a66; font-weight: 500;">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                @if(!$hasData)
                    <p style="text-align: center; margin-top: 0.75rem; color: #9abfac; font-size: 0.8rem;">Данные появятся после формирования и оплаты счетов</p>
                @endif
            </div>

            {{-- Active Students List (scrollable) --}}
            <div style="border-radius: 0.75rem; background: white; border: 1px solid #e7f3eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05); display: flex; flex-direction: column; overflow: hidden;">
                {{-- Header with filters --}}
                <div style="padding: 1rem 1.25rem; border-bottom: 1px solid #e7f3eb; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;">
                    <div>
                        <h3 style="color: #0d1b12; font-weight: 700; font-size: 1rem; margin: 0;">Активные ученики</h3>
                        <span style="color: #4c9a66; font-size: 0.75rem;">Нажмите на ученика для детализации</span>
                    </div>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <select wire:model.live="filterGroup" style="background: #f6f8f6; border: 1px solid #e7f3eb; color: #0d1b12; font-size: 0.75rem; border-radius: 0.5rem; padding: 0.35rem 0.5rem; cursor: pointer;">
                            <option value="">Все группы</option>
                            @foreach($this->groupOptions as $gId => $gName)
                                <option value="{{ $gId }}">{{ $gName }}</option>
                            @endforeach
                        </select>
                        <select wire:model.live="filterPaymentStatus" style="background: #f6f8f6; border: 1px solid #e7f3eb; color: #0d1b12; font-size: 0.75rem; border-radius: 0.5rem; padding: 0.35rem 0.5rem; cursor: pointer;">
                            <option value="">Все статусы</option>
                            <option value="paid">Оплачено</option>
                            <option value="pending">Ожидает</option>
                            <option value="overdue">Просрочено</option>
                            <option value="no_invoice">Нет счёта</option>
                        </select>
                        <span style="background: rgba(19,236,91,0.1); color: #0d1b12; font-size: 0.7rem; font-weight: 700; padding: 0.25rem 0.6rem; border-radius: 9999px;">{{ $this->filteredEnrollments->count() }}</span>
                    </div>
                </div>

                {{-- Scrollable list --}}
                <div style="flex: 1; overflow-y: auto; max-height: 340px;">
                    @forelse($this->filteredEnrollments as $e)
                        @php
                            $statusConf = match($e->payment_status) {
                                'paid' => ['icon' => 'check_circle', 'color' => '#22c55e', 'bg' => 'rgba(34,197,94,0.1)', 'label' => 'Оплачено'],
                                'pending' => ['icon' => 'schedule', 'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,0.1)', 'label' => 'Ожидает'],
                                'overdue' => ['icon' => 'error', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,0.1)', 'label' => 'Просрочено'],
                                default => ['icon' => 'draft', 'color' => '#9ca3af', 'bg' => 'rgba(156,163,175,0.1)', 'label' => 'Нет счёта'],
                            };
                        @endphp
                        <div wire:click="openChildDetail({{ $e->child_id }})"
                             style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 1.25rem; border-bottom: 1px solid #f3f4f6; cursor: pointer; transition: background 0.15s;"
                             onmouseover="this.style.background='#f6f8f6'" onmouseout="this.style.background='transparent'">
                            <div style="display: flex; align-items: center; gap: 0.75rem; min-width: 0; flex: 1;">
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #13ec5b, #0dba48); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 700; flex-shrink: 0;">
                                    {{ mb_substr($e->child_name, 0, 1) }}
                                </div>
                                <div style="min-width: 0;">
                                    <div style="font-size: 0.875rem; font-weight: 600; color: #0d1b12; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $e->child_name }}</div>
                                    <div style="font-size: 0.7rem; color: #4c9a66; display: flex; align-items: center; gap: 0.5rem;">
                                        <span>{{ $e->group_name }}</span>
                                        <span>•</span>
                                        <span>{{ $e->parent_name }}</span>
                                        @if($e->present_days > 0 || $e->absent_days > 0 || $e->sick_days > 0)
                                            <span>•</span>
                                            <span style="display: flex; align-items: center; gap: 0.2rem;">
                                                <span class="material-symbols-outlined" style="font-size: 12px; color: #22c55e;">check</span>{{ $e->present_days }}
                                                @if($e->sick_days > 0)
                                                    <span class="material-symbols-outlined" style="font-size: 12px; color: #ef4444; margin-left: 2px;">sick</span>{{ $e->sick_days }}
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;">
                                <div style="text-align: right;">
                                    <div style="font-size: 0.875rem; font-weight: 700; color: #0d1b12;">{{ number_format($e->total, 0, ',', ' ') }} ₽</div>
                                    @if($e->extra_price > 0)
                                        <div style="font-size: 0.65rem; color: #f59e0b;">+{{ number_format($e->extra_price, 0, ',', ' ') }} доп</div>
                                    @endif
                                </div>
                                <span class="material-symbols-outlined" style="font-size: 18px; color: {{ $statusConf['color'] }}; background: {{ $statusConf['bg'] }}; padding: 3px; border-radius: 4px;" title="{{ $statusConf['label'] }}">{{ $statusConf['icon'] }}</span>
                                <span class="material-symbols-outlined" style="font-size: 16px; color: #d1d5db;">chevron_right</span>
                            </div>
                        </div>
                    @empty
                        <div style="padding: 3rem; text-align: center;">
                            <span class="material-symbols-outlined" style="font-size: 48px; color: #e7f3eb;">search_off</span>
                            <p style="color: #4c9a66; font-size: 0.875rem; margin-top: 0.5rem;">Нет учеников по фильтрам</p>
                        </div>
                    @endforelse
                </div>

                {{-- Footer --}}
                <div style="padding: 0.75rem 1.25rem; border-top: 1px solid #e7f3eb; display: flex; justify-content: space-between; align-items: center; flex-shrink: 0; background: #f9fafb;">
                    <span style="font-size: 0.75rem; color: #4c9a66;">Итого по фильтру:</span>
                    <span style="font-size: 1rem; font-weight: 700; color: #0d1b12;">{{ number_format($this->filteredEnrollments->sum('total'), 0, ',', ' ') }} ₽/мес</span>
                </div>
            </div>
        </div>

        {{-- Recent Transactions Table --}}
        <div style="border-radius: 0.75rem; background: white; border: 1px solid #e7f3eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05); overflow: hidden;">
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid #e7f3eb;">
                <h2 style="color: #0d1b12; font-size: 1.125rem; font-weight: 700;">Последние транзакции</h2>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; text-align: left; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f6f8f6; border-bottom: 1px solid #e7f3eb;">
                            <th style="padding: 0.875rem 1.5rem; font-size: 0.7rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66;">Родитель</th>
                            <th style="padding: 0.875rem 1.5rem; font-size: 0.7rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66;">Invoice ID</th>
                            <th style="padding: 0.875rem 1.5rem; font-size: 0.7rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66;">Дата</th>
                            <th style="padding: 0.875rem 1.5rem; font-size: 0.7rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66;">Сумма</th>
                            <th style="padding: 0.875rem 1.5rem; font-size: 0.7rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66;">Статус</th>
                            <th style="padding: 0.875rem 1.5rem; font-size: 0.7rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66; text-align: right;">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->recentTransactions as $tx)
                            @php
                                $total = (float)$tx->base_amount + (float)$tx->extra_services_amount;
                                $sc = match($tx->status) {
                                    'paid' => ['bg' => 'rgba(34,197,94,0.1)', 'color' => '#15803d', 'label' => 'Оплачено'],
                                    'pending' => ['bg' => 'rgba(245,158,11,0.1)', 'color' => '#a16207', 'label' => 'Ожидает'],
                                    'overdue' => ['bg' => 'rgba(239,68,68,0.1)', 'color' => '#b91c1c', 'label' => 'Просрочено'],
                                    default => ['bg' => 'rgba(156,163,175,0.1)', 'color' => '#6b7280', 'label' => $tx->status ?? '—'],
                                };
                            @endphp
                            <tr style="border-bottom: 1px solid #f3f4f6;">
                                <td style="padding: 1rem 1.5rem;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #13ec5b, #0dba48); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 700;">
                                            {{ mb_substr($tx->child?->parent_name ?? '?', 0, 1) }}
                                        </div>
                                        <div>
                                            <span style="font-size: 0.875rem; font-weight: 500; color: #0d1b12;">{{ $tx->child?->parent_name ?? '—' }}</span>
                                            <span style="display: block; font-size: 0.75rem; color: #4c9a66;">Ребёнок: {{ $tx->child?->first_name ?? '—' }} {{ $tx->child?->last_name ?? '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 1rem 1.5rem; font-size: 0.875rem; color: #0d1b12;">INV-{{ str_pad($tx->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td style="padding: 1rem 1.5rem; font-size: 0.875rem; color: #4c9a66;">{{ $tx->due_date ? $tx->due_date->format('d.m.Y') : '—' }}</td>
                                <td style="padding: 1rem 1.5rem; font-size: 0.875rem; font-weight: 500; color: #0d1b12;">{{ number_format($total, 0, ',', ' ') }} ₽</td>
                                <td style="padding: 1rem 1.5rem;">
                                    <span style="display: inline-flex; align-items: center; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; background: {{ $sc['bg'] }}; color: {{ $sc['color'] }};">{{ $sc['label'] }}</span>
                                </td>
                                <td style="padding: 1rem 1.5rem; text-align: right;">
                                    @if($tx->status !== 'paid')
                                        <button wire:click="markPaid({{ $tx->id }})" style="color: #4c9a66; background: none; border: none; cursor: pointer;" title="Отметить оплаченным">
                                            <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
                                        </button>
                                    @else
                                        <span style="color: #9abfac;">
                                            <span class="material-symbols-outlined" style="font-size: 20px;">download</span>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 3rem 1.5rem; text-align: center;">
                                    <span class="material-symbols-outlined" style="font-size: 48px; color: #e7f3eb; display: block; margin-bottom: 0.5rem;">receipt_long</span>
                                    <span style="font-size: 0.875rem; font-weight: 500; color: #4c9a66; display: block;">Нет транзакций</span>
                                    <span style="font-size: 0.8rem; color: #9abfac; display: block; margin-top: 0.25rem;">Нажмите «Сформировать счета» чтобы создать</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ═══ Child Detail Modal ═══ --}}
    @if($showChildDetail && $childDetailData)
        <div style="position: fixed; inset: 0; z-index: 50; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);"
             wire:click.self="closeChildDetail">
            <div style="border-radius: 0.75rem; width: 100%; max-width: 580px; background: white; box-shadow: 0 25px 50px rgba(0,0,0,0.2); max-height: 90vh; overflow-y: auto;">

                {{-- Modal Header --}}
                <div style="padding: 1.5rem; border-bottom: 1px solid #e7f3eb; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; background: white; z-index: 1; border-radius: 0.75rem 0.75rem 0 0;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #13ec5b, #0dba48); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem; font-weight: 700;">
                            {{ mb_substr($childDetailData['child_name'], 0, 1) }}
                        </div>
                        <div>
                            <h3 style="font-size: 1.125rem; font-weight: 700; color: #0d1b12; margin: 0;">{{ $childDetailData['child_name'] }}</h3>
                            <span style="font-size: 0.8rem; color: #4c9a66;">{{ $childDetailData['group_name'] }} • {{ $childDetailData['parent_name'] }}</span>
                        </div>
                    </div>
                    <button wire:click="closeChildDetail" style="background: none; border: none; cursor: pointer; color: #9ca3af; padding: 0.25rem;">
                        <span class="material-symbols-outlined" style="font-size: 24px;">close</span>
                    </button>
                </div>

                <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1.5rem;">

                    {{-- Invoice Breakdown --}}
                    <div>
                        <h4 style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">receipt_long</span> Детализация счёта
                        </h4>
                        <div style="background: #f6f8f6; border-radius: 0.5rem; overflow: hidden;">
                            @foreach($childDetailData['invoice_lines'] as $line)
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; {{ !$loop->last ? 'border-bottom: 1px solid #e7f3eb;' : '' }}">
                                    <span style="font-size: 0.875rem; color: #0d1b12;">{{ $line['name'] }}</span>
                                    <span style="font-size: 0.875rem; font-weight: 600; color: #0d1b12;">{{ number_format($line['amount'], 0, ',', ' ') }} ₽</span>
                                </div>
                            @endforeach
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; background: #e7f3eb;">
                                <span style="font-size: 0.875rem; font-weight: 700; color: #0d1b12;">Итого</span>
                                <span style="font-size: 1.1rem; font-weight: 900; color: #0d1b12;">{{ number_format($childDetailData['grand_total'], 0, ',', ' ') }} ₽</span>
                            </div>
                        </div>
                    </div>

                    {{-- Attendance Summary --}}
                    <div>
                        <h4 style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">calendar_month</span> Посещаемость за {{ now()->translatedFormat('F') }}
                        </h4>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem;">
                            <div style="text-align: center; padding: 0.75rem 0.5rem; background: rgba(34,197,94,0.08); border-radius: 0.5rem;">
                                <span class="material-symbols-outlined" style="font-size: 22px; color: #22c55e; display: block; margin-bottom: 0.25rem;">check_circle</span>
                                <span style="font-size: 1.25rem; font-weight: 700; color: #0d1b12; display: block;">{{ $childDetailData['attendance']['present'] }}</span>
                                <span style="font-size: 0.65rem; color: #4c9a66;">Присутств.</span>
                            </div>
                            <div style="text-align: center; padding: 0.75rem 0.5rem; background: rgba(239,68,68,0.08); border-radius: 0.5rem;">
                                <span class="material-symbols-outlined" style="font-size: 22px; color: #ef4444; display: block; margin-bottom: 0.25rem;">sick</span>
                                <span style="font-size: 1.25rem; font-weight: 700; color: #0d1b12; display: block;">{{ $childDetailData['attendance']['sick'] }}</span>
                                <span style="font-size: 0.65rem; color: #4c9a66;">Болезнь</span>
                            </div>
                            <div style="text-align: center; padding: 0.75rem 0.5rem; background: rgba(245,158,11,0.08); border-radius: 0.5rem;">
                                <span class="material-symbols-outlined" style="font-size: 22px; color: #f59e0b; display: block; margin-bottom: 0.25rem;">cancel</span>
                                <span style="font-size: 1.25rem; font-weight: 700; color: #0d1b12; display: block;">{{ $childDetailData['attendance']['absent'] }}</span>
                                <span style="font-size: 0.65rem; color: #4c9a66;">Пропуск</span>
                            </div>
                            <div style="text-align: center; padding: 0.75rem 0.5rem; background: rgba(59,130,246,0.08); border-radius: 0.5rem;">
                                <span class="material-symbols-outlined" style="font-size: 22px; color: #3b82f6; display: block; margin-bottom: 0.25rem;">beach_access</span>
                                <span style="font-size: 1.25rem; font-weight: 700; color: #0d1b12; display: block;">{{ $childDetailData['attendance']['vacation'] }}</span>
                                <span style="font-size: 0.65rem; color: #4c9a66;">Отпуск</span>
                            </div>
                        </div>

                        {{-- Day-by-day breakdown --}}
                        @if(count($childDetailData['attendance_records']) > 0)
                            <div style="margin-top: 0.75rem; display: flex; flex-wrap: wrap; gap: 0.35rem;">
                                @foreach($childDetailData['attendance_records'] as $rec)
                                    @php
                                        $dayConf = match($rec['status']) {
                                            'present' => ['bg' => '#22c55e', 'title' => 'Присутствовал'],
                                            'sick' => ['bg' => '#ef4444', 'title' => 'Болезнь'],
                                            'absent' => ['bg' => '#f59e0b', 'title' => 'Пропуск'],
                                            'vacation' => ['bg' => '#3b82f6', 'title' => 'Отпуск'],
                                            default => ['bg' => '#d1d5db', 'title' => $rec['status']],
                                        };
                                    @endphp
                                    <span title="{{ $rec['date'] }} — {{ $dayConf['title'] }}{{ $rec['comment'] ? ': '.$rec['comment'] : '' }}"
                                          style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 26px; border-radius: 4px; background: {{ $dayConf['bg'] }}; color: white; font-size: 0.65rem; font-weight: 600; cursor: help;">
                                        {{ $rec['date'] }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p style="margin-top: 0.5rem; font-size: 0.8rem; color: #9abfac;">Нет данных о посещаемости за этот месяц</p>
                        @endif
                    </div>

                    {{-- Extra Services --}}
                    @if(count($childDetailData['extra_services']) > 0)
                        <div>
                            <h4 style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #4c9a66; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">star</span> Дополнительные услуги
                            </h4>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                @foreach($childDetailData['extra_services'] as $svc)
                                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.6rem 0.75rem; background: #f6f8f6; border-radius: 0.5rem;">
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span class="material-symbols-outlined" style="font-size: 18px; color: #13ec5b;">verified</span>
                                            <span style="font-size: 0.875rem; font-weight: 500; color: #0d1b12;">{{ $svc['name'] }}</span>
                                        </div>
                                        <span style="font-size: 0.875rem; font-weight: 600; color: #0d1b12;">{{ number_format($svc['price'], 0, ',', ' ') }} ₽</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Payment Status & Action --}}
                    <div style="background: #f6f8f6; border-radius: 0.5rem; padding: 1rem; display: flex; align-items: center; justify-content: space-between;">
                        @php
                            $payConf = match($childDetailData['payment_status']) {
                                'paid' => ['icon' => 'check_circle', 'color' => '#22c55e', 'bg' => 'rgba(34,197,94,0.1)', 'label' => 'Оплачено'],
                                'pending' => ['icon' => 'schedule', 'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,0.1)', 'label' => 'Ожидает оплаты'],
                                'overdue' => ['icon' => 'error', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,0.1)', 'label' => 'Просрочено'],
                                default => ['icon' => 'draft', 'color' => '#9ca3af', 'bg' => 'rgba(156,163,175,0.1)', 'label' => 'Счёт не сформирован'],
                            };
                        @endphp
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span class="material-symbols-outlined" style="font-size: 22px; color: {{ $payConf['color'] }}; background: {{ $payConf['bg'] }}; padding: 4px; border-radius: 6px;">{{ $payConf['icon'] }}</span>
                            <div>
                                <span style="font-size: 0.875rem; font-weight: 600; color: #0d1b12;">{{ $payConf['label'] }}</span>
                                <span style="display: block; font-size: 0.7rem; color: #4c9a66;">{{ now()->translatedFormat('F Y') }}</span>
                            </div>
                        </div>
                        @if($childDetailData['payment_status'] === 'pending' && $childDetailData['charge_id'])
                            <button wire:click="markPaid({{ $childDetailData['charge_id'] }})"
                                    style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.5rem 1rem; border-radius: 0.5rem; background: #13ec5b; color: #102216; font-size: 0.8rem; font-weight: 700; border: none; cursor: pointer;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">check</span> Оплатить
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ═══ Generate Modal ═══ --}}
    @if($showGenerateModal)
        <div style="position: fixed; inset: 0; z-index: 50; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);">
            <div style="border-radius: 0.75rem; padding: 2rem; width: 100%; max-width: 28rem; background: white; box-shadow: 0 25px 50px rgba(0,0,0,0.2);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <span class="material-symbols-outlined" style="font-size: 28px; color: #13ec5b;">receipt_long</span>
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #0d1b12;">Сформировать счета</h3>
                </div>
                <p style="font-size: 0.875rem; color: #4c9a66; margin-bottom: 1.5rem;">
                    Будет создано <strong style="color: #0d1b12;">{{ $this->activeChildrenCount }}</strong> счетов
                    на сумму <strong style="color: #0d1b12;">{{ number_format($this->expectedRevenue, 0, ',', ' ') }} ₽</strong>
                </p>
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #0d1b12; margin-bottom: 0.25rem;">Период</label>
                        <input type="month" wire:model="billingMonth" style="width: 100%; border-radius: 0.5rem; border: 1px solid #e7f3eb; padding: 0.5rem 0.75rem; font-size: 0.875rem; background: #f6f8f6;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #0d1b12; margin-bottom: 0.25rem;">Срок оплаты</label>
                        <input type="date" wire:model="dueDate" style="width: 100%; border-radius: 0.5rem; border: 1px solid #e7f3eb; padding: 0.5rem 0.75rem; font-size: 0.875rem; background: #f6f8f6;">
                    </div>
                </div>
                <div style="display: flex; gap: 0.75rem;">
                    <button wire:click="generateCharges" style="flex: 1; padding: 0.75rem 1rem; border-radius: 0.5rem; background: #13ec5b; color: #102216; font-weight: 700; font-size: 0.875rem; border: none; cursor: pointer;">Сформировать</button>
                    <button wire:click="$set('showGenerateModal', false)" style="padding: 0.75rem 1rem; border-radius: 0.5rem; background: #f6f8f6; color: #0d1b12; font-weight: 500; font-size: 0.875rem; border: 1px solid #e7f3eb; cursor: pointer;">Отмена</button>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>