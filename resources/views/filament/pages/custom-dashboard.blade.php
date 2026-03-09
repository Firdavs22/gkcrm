<x-filament-panels::page>
    @include('filament.partials.kindergarten-theme')

    <style>
        .kgd-root {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            width: 100%;
            min-width: 0;
            font-family: 'Lexend', 'Noto Sans', sans-serif;
            color: #0d1b12;
        }

        .dark .kgd-root {
            color: #ecfdf3;
        }

        .kgd-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .kgd-header-left h2 {
            margin: 0;
            font-size: 2rem;
            line-height: 1.1;
            font-weight: 900;
            letter-spacing: -0.02em;
        }

        .kgd-header-left p {
            margin: 0.375rem 0 0;
            color: #6b7280;
            font-size: 1.05rem;
        }

        .dark .kgd-header-left p {
            color: #9ca3af;
        }

        .kgd-header-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex: 1;
            min-width: 280px;
            max-width: 860px;
        }

        .kgd-search-wrap {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .kgd-search-wrap input {
            width: 100%;
            height: 3rem;
            border: 1px solid #d1d5db;
            border-radius: 0.9rem;
            background: #fff;
            color: #0d1b12;
            padding: 0 1rem 0 2.75rem;
            font-size: 1rem;
            outline: none;
            box-sizing: border-box;
        }

        .dark .kgd-search-wrap input {
            background: #1a2e22;
            border-color: #2f4238;
            color: #ecfdf3;
        }

        .kgd-search-wrap .material-symbols-outlined {
            position: absolute;
            left: 0.75rem;
            top: 0.75rem;
            color: #9ca3af;
        }

        .kgd-bell {
            position: relative;
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.8rem;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
        }

        .dark .kgd-bell {
            background: #1a2e22;
            border-color: #2f4238;
            color: #9ca3af;
        }

        .kgd-bell-dot {
            position: absolute;
            right: 0.5rem;
            top: 0.5rem;
            width: 0.45rem;
            height: 0.45rem;
            border-radius: 999px;
            background: #ef4444;
        }

        .kgd-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .kgd-card {
            border: 1px solid #dbe4dc;
            border-radius: 1rem;
            background: #fff;
            padding: 1.25rem;
            min-width: 0;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .dark .kgd-card {
            background: #1a2e22;
            border-color: #2f4238;
            box-shadow: none;
        }

        .kgd-card-top {
            display: flex;
            justify-content: space-between;
            gap: 0.75rem;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .kgd-icon {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .kgd-icon.blue { background: #eff6ff; color: #2563eb; }
        .kgd-icon.amber { background: #fffbeb; color: #d97706; }
        .kgd-icon.violet { background: #f5f3ff; color: #7c3aed; }

        .kgd-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .kgd-pill.pos { background: #dcfce7; color: #15803d; }
        .kgd-pill.neg { background: #fef2f2; color: #dc2626; }

        .dark .kgd-pill.pos { background: rgba(22, 163, 74, 0.2); color: #86efac; }
        .dark .kgd-pill.neg { background: rgba(220, 38, 38, 0.2); color: #fca5a5; }

        .kgd-card-label {
            color: #6b7280;
            font-size: 1rem;
            font-weight: 500;
            margin: 0;
        }

        .dark .kgd-card-label { color: #9ca3af; }

        .kgd-card-value {
            margin: 0.25rem 0 0;
            font-size: 2.1rem;
            line-height: 1.1;
            font-weight: 800;
            color: #0d1b12;
        }

        .dark .kgd-card-value { color: #ecfdf3; }

        .kgd-card-note {
            margin: 0.4rem 0 0;
            font-size: 0.95rem;
            color: #9ca3af;
        }

        .kgd-main {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
            gap: 1rem;
        }

        .kgd-revenue {
            border: 1px solid #dbe4dc;
            border-radius: 1rem;
            background: #fff;
            padding: 1.25rem;
            min-width: 0;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .dark .kgd-revenue {
            background: #1a2e22;
            border-color: #2f4238;
            box-shadow: none;
        }

        .kgd-revenue-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .kgd-revenue-title {
            margin: 0;
            font-size: 1.45rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .kgd-revenue-sub {
            margin: 0.25rem 0 0;
            color: #6b7280;
            font-size: 1rem;
        }

        .dark .kgd-revenue-sub { color: #9ca3af; }

        .kgd-revenue-sum {
            font-size: 2.25rem;
            font-weight: 900;
            line-height: 1.1;
            color: #0d1b12;
            margin: 0;
            white-space: nowrap;
        }

        .dark .kgd-revenue-sum { color: #ecfdf3; }

        .kgd-chart {
            min-height: 240px;
            width: 100%;
            position: relative;
            padding-top: 0.5rem;
        }

        .kgd-empty {
            min-height: 220px;
            border-radius: 0.75rem;
            border: 1px dashed #cbd5e1;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            text-align: center;
            padding: 1rem;
            box-sizing: border-box;
        }

        .dark .kgd-empty { border-color: #334155; color: #94a3b8; }

        .kgd-months {
            margin-top: 0.75rem;
            display: grid;
            grid-template-columns: repeat(8, minmax(0, 1fr));
            gap: 0.2rem;
            align-items: center;
        }

        .kgd-months span {
            text-align: center;
            font-size: 0.76rem;
            text-transform: uppercase;
            color: #9ca3af;
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            padding: 0 0.2rem;
        }

        .kgd-schedule {
            border: 1px solid #dbe4dc;
            border-radius: 1rem;
            background: #fff;
            padding: 1.25rem;
            min-width: 0;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
        }

        .dark .kgd-schedule {
            background: #1a2e22;
            border-color: #2f4238;
            box-shadow: none;
        }

        .kgd-schedule-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .kgd-schedule-head h3 {
            margin: 0;
            font-size: 1.45rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .kgd-schedule-head button {
            border: none;
            background: none;
            color: #0ea841;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .kgd-timeline {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .kgd-timeline-line {
            position: absolute;
            left: 3.65rem;
            top: 0.6rem;
            bottom: 0.6rem;
            width: 2px;
            background: #e5e7eb;
        }

        .dark .kgd-timeline-line { background: #334155; }

        .kgd-time-item {
            position: relative;
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
        }

        .kgd-time {
            width: 3rem;
            flex-shrink: 0;
            text-align: right;
            padding-top: 0.1rem;
        }

        .kgd-time b {
            display: block;
            font-size: 0.95rem;
            line-height: 1.1;
        }

        .kgd-time span {
            display: block;
            font-size: 0.68rem;
            color: #9ca3af;
            text-transform: uppercase;
            line-height: 1;
            margin-top: 0.1rem;
        }

        .kgd-dot {
            width: 0.75rem;
            height: 0.75rem;
            border-radius: 999px;
            border: 2px solid #fff;
            margin-top: 0.4rem;
            flex-shrink: 0;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        }

        .dark .kgd-dot { border-color: #1a2e22; }

        .kgd-dot.g { background: #13ec5b; }
        .kgd-dot.o { background: #fb923c; }
        .kgd-dot.b { background: #60a5fa; }
        .kgd-dot.v { background: #a78bfa; }

        .kgd-time-content {
            flex: 1;
            min-width: 0;
            border-radius: 0.75rem;
            padding: 0.75rem;
        }

        .kgd-time-content p {
            margin: 0;
        }

        .kgd-time-content .t {
            font-size: 0.98rem;
            font-weight: 800;
            line-height: 1.2;
            color: #0d1b12;
        }

        .dark .kgd-time-content .t { color: #ecfdf3; }

        .kgd-time-content .d {
            margin-top: 0.2rem;
            font-size: 0.86rem;
            color: #6b7280;
            overflow-wrap: anywhere;
        }

        .dark .kgd-time-content .d { color: #9ca3af; }

        .kgd-time-content.g { background: #ecfdf3; }
        .kgd-time-content.o { background: #fff7ed; }
        .kgd-time-content.b { background: #eff6ff; }
        .kgd-time-content.v { background: #f5f3ff; }

        .dark .kgd-time-content.g { background: rgba(34, 197, 94, 0.12); }
        .dark .kgd-time-content.o { background: rgba(245, 158, 11, 0.12); }
        .dark .kgd-time-content.b { background: rgba(59, 130, 246, 0.12); }
        .dark .kgd-time-content.v { background: rgba(139, 92, 246, 0.12); }

        .kgd-schedule-footer {
            margin-top: auto;
            padding-top: 0.8rem;
            display: flex;
            justify-content: center;
        }

        .kgd-schedule-footer button {
            border: none;
            background: none;
            color: #6b7280;
            font-size: 0.95rem;
            cursor: pointer;
            display: inline-flex;
            gap: 0.4rem;
            align-items: center;
        }

        .kgd-comm {
            border: 1px solid #dbe4dc;
            border-radius: 1rem;
            background: #fff;
            padding: 1.25rem;
            min-width: 0;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
        }

        .dark .kgd-comm {
            background: #1a2e22;
            border-color: #2f4238;
            box-shadow: none;
        }

        .kgd-comm-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .kgd-comm-head h3 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .kgd-comm-head button {
            border: none;
            background: none;
            color: #9ca3af;
            cursor: pointer;
        }

        .kgd-comm-table-wrap {
            width: 100%;
            min-width: 0;
            max-height: 460px;
            overflow: auto;
        }

        .kgd-comm-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .kgd-comm-table th {
            text-align: left;
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #9ca3af;
            font-weight: 700;
            padding: 0.7rem 0.5rem;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 2;
            background: #fff;
        }

        .dark .kgd-comm-table th {
            border-bottom-color: #334155;
            background: #1a2e22;
        }

        .kgd-comm-table td {
            font-size: 0.92rem;
            padding: 0.7rem 0.5rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .dark .kgd-comm-table td {
            border-bottom-color: #334155;
        }

        .kgd-parent {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            min-width: 0;
        }

        .kgd-avatar {
            width: 2rem;
            height: 2rem;
            border-radius: 999px;
            flex-shrink: 0;
            background: #e5e7eb;
            color: #6b7280;
            font-size: 0.72rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .dark .kgd-avatar { background: #334155; color: #cbd5e1; }

        .kgd-status {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.5rem;
            border-radius: 0.45rem;
            font-size: 0.75rem;
            font-weight: 700;
            max-width: 100%;
            white-space: nowrap;
        }

        .kgd-mobile-list { display: none; }

        .kgd-mobile-card {
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 0.85rem;
            background: #fff;
        }

        .dark .kgd-mobile-card {
            background: rgba(17, 24, 39, 0.2);
            border-color: #334155;
        }

        @media (max-width: 1279px) {
            .kgd-main {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 1024px) {
            .kgd-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kgd-header-left h2 { font-size: 1.85rem; }
            .kgd-header-left p { font-size: 1rem; }
        }

        @media (max-width: 768px) {
            .kgd-root { gap: 1rem; }

            .kgd-header {
                align-items: stretch;
            }

            .kgd-header-left h2 { font-size: 1.65rem; }
            .kgd-header-left p { font-size: 0.95rem; }

            .kgd-header-right {
                width: 100%;
                max-width: none;
                min-width: 0;
            }

            .kgd-stats {
                grid-template-columns: 1fr;
            }

            .kgd-months {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .kgd-comm-table-wrap { display: none; }
            .kgd-mobile-list {
                display: flex;
                flex-direction: column;
                gap: 0.6rem;
                margin-top: 0.25rem;
                max-height: 460px;
                overflow-y: auto;
            }

            .kgd-time {
                width: 2.65rem;
            }

            .kgd-timeline-line {
                left: 3.1rem;
            }
        }
    </style>

    @php
        $leadsGrowth = $this->leadsGrowth;
        $leadsGrowthPositive = $leadsGrowth >= 0;
        $occupancyPositive = $this->occupancyRate >= 80;
        $attendancePositive = $this->todayAttendance['rate'] >= 70;

        $revenues = $this->monthlyRevenue;
        $hasRevenueData = collect($revenues)->sum('revenue') > 0;
        $maxRevenue = max(array_column($revenues, 'revenue')) ?: 1;
        $points = [];
        $count = count($revenues);
        $width = 478;
        $height = 160;

        if ($count > 0) {
            foreach ($revenues as $i => $item) {
                $x = $count > 1 ? round($i * $width / ($count - 1)) : (int) round($width / 2);
                $y = $height - round(($item['revenue'] / $maxRevenue) * ($height - 20)) - 10;
                $points[] = "$x $y";
            }
        } else {
            $points = ["0 " . ($height - 10), "$width " . ($height - 10)];
        }

        $pathLine = 'M' . implode(' L', $points);
        $pathArea = $pathLine . " L{$width} {$height} L0 {$height} Z";
    @endphp

    <div class="kgd-root">
        <header class="kgd-header">
            <div class="kgd-header-left">
                <h2>Инфопанель</h2>
                <p>С возвращением, {{ auth()->user()->name }}! Вот актуальная картина по детскому саду на сегодня.</p>
            </div>

            <div class="kgd-header-right">
                <label class="kgd-search-wrap">
                    <input type="text" placeholder="Поиск по детям и родителям..." />
                    <span class="material-symbols-outlined">search</span>
                </label>
                <button type="button" class="kgd-bell" aria-label="Уведомления">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="kgd-bell-dot"></span>
                </button>
            </div>
        </header>

        <section class="kgd-stats">
            <article class="kgd-card">
                <div class="kgd-card-top">
                    <span class="kgd-icon blue"><span class="material-symbols-outlined">child_care</span></span>
                    <span class="kgd-pill {{ $attendancePositive ? 'pos' : 'neg' }}">
                        <span class="material-symbols-outlined" style="font-size: 16px;">{{ $attendancePositive ? 'trending_up' : 'trending_down' }}</span>
                        {{ $this->todayAttendance['rate'] }}%
                    </span>
                </div>
                <p class="kgd-card-label">Всего детей</p>
                <p class="kgd-card-value">{{ $this->activeChildrenCount }}</p>
                <p class="kgd-card-note">Активные зачисления</p>
            </article>

            <article class="kgd-card">
                <div class="kgd-card-top">
                    <span class="kgd-icon amber"><span class="material-symbols-outlined">star</span></span>
                    <span class="kgd-pill {{ $leadsGrowthPositive ? 'pos' : 'neg' }}">
                        <span class="material-symbols-outlined" style="font-size: 16px;">{{ $leadsGrowthPositive ? 'trending_up' : 'trending_down' }}</span>
                        {{ $leadsGrowthPositive ? '+' : '' }}{{ $leadsGrowth }}%
                    </span>
                </div>
                <p class="kgd-card-label">Новые лиды ({{ now()->locale('ru')->isoFormat('MMMM') }})</p>
                <p class="kgd-card-value">{{ $this->newLeadsCount }}</p>
                <p class="kgd-card-note">Потенциальные зачисления</p>
            </article>

            <article class="kgd-card">
                <div class="kgd-card-top">
                    <span class="kgd-icon violet"><span class="material-symbols-outlined">meeting_room</span></span>
                    <span class="kgd-pill {{ $occupancyPositive ? 'pos' : 'neg' }}">
                        <span class="material-symbols-outlined" style="font-size: 16px;">{{ $occupancyPositive ? 'trending_up' : 'trending_down' }}</span>
                        {{ $this->occupancyRate }}%
                    </span>
                </div>
                <p class="kgd-card-label">Заполняемость</p>
                <p class="kgd-card-value">{{ $this->occupancyRate }}%</p>
                <p class="kgd-card-note">{{ $this->availableSpots }} мест свободно</p>
            </article>
        </section>

        <section class="kgd-main">
            <article class="kgd-revenue">
                <div class="kgd-revenue-head">
                    <div>
                        <h3 class="kgd-revenue-title">Обзор выручки</h3>
                        <p class="kgd-revenue-sub">Динамика с начала года</p>
                    </div>
                    <p class="kgd-revenue-sum">{{ number_format($this->totalRevenueYtd, 0, ',', ' ') }} ₸</p>
                </div>

                <div class="kgd-chart">
                    @if($hasRevenueData)
                        <svg class="w-full h-full" fill="none" preserveAspectRatio="none" viewBox="0 0 478 160"
                            xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="kgRevenueGradient" x1="239" y1="0" x2="239" y2="160" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#13ec5b" stop-opacity="0.22" />
                                    <stop offset="1" stop-color="#13ec5b" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            <path d="{{ $pathArea }}" fill="url(#kgRevenueGradient)" />
                            <path d="{{ $pathLine }}" stroke="#13ec5b" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    @else
                        <div class="kgd-empty">Пока нет данных по выручке за выбранный период.</div>
                    @endif
                </div>

                <div class="kgd-months">
                    @foreach($revenues as $index => $item)
                        <span>{{ now()->subMonths(($count - 1) - $index)->locale('ru')->isoFormat('MMM') }}</span>
                    @endforeach
                </div>
            </article>

            <article class="kgd-schedule">
                <div class="kgd-schedule-head">
                    <h3>Расписание дня</h3>
                    <button type="button">Все события</button>
                </div>

                <div class="kgd-timeline">
                    <div class="kgd-timeline-line"></div>

                    <div class="kgd-time-item">
                        <div class="kgd-time"><b>09:00</b><span>утра</span></div>
                        <span class="kgd-dot g"></span>
                        <div class="kgd-time-content g">
                            <p class="t">Утренний сбор</p>
                            <p class="d">Главный зал • Все группы</p>
                        </div>
                    </div>

                    <div class="kgd-time-item">
                        <div class="kgd-time"><b>10:30</b><span>утра</span></div>
                        <span class="kgd-dot o"></span>
                        <div class="kgd-time-content o">
                            <p class="t">Полезный перекус</p>
                            <p class="d">Столовая • Фрукты и сок</p>
                        </div>
                    </div>

                    <div class="kgd-time-item">
                        <div class="kgd-time"><b>11:00</b><span>утра</span></div>
                        <span class="kgd-dot b"></span>
                        <div class="kgd-time-content b">
                            <p class="t">Учебные активности</p>
                            <p class="d">Классы • Творчество и математика</p>
                        </div>
                    </div>

                    <div class="kgd-time-item">
                        <div class="kgd-time"><b>13:00</b><span>дня</span></div>
                        <span class="kgd-dot v"></span>
                        <div class="kgd-time-content v">
                            <p class="t">Тихий час</p>
                            <p class="d">Комнаты отдыха • Спокойная музыка</p>
                        </div>
                    </div>
                </div>

                <div class="kgd-schedule-footer">
                    <button type="button"><span class="material-symbols-outlined" style="font-size: 18px;">add_circle</span>Добавить событие</button>
                </div>
            </article>
        </section>

        <section class="kgd-comm">
            <div class="kgd-comm-head">
                <h3>Последние коммуникации с родителями</h3>
                <button type="button" aria-label="Дополнительные действия">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>

            <div class="kgd-mobile-list">
                @forelse($this->recentActivities as $activity)
                    @php
                        $lead = $activity->lead;
                        $statusConf = $this->statuses[$lead?->status] ?? ['label' => $lead?->status ?? 'Без статуса', 'color' => '#6b7280'];
                        $parentName = $lead?->parent_name ?? 'Неизвестно';
                        $childFromRelation = trim(($lead?->child?->first_name ?? '') . ' ' . ($lead?->child?->last_name ?? ''));
                        $childName = $lead?->child_name ?: ($childFromRelation ?: '—');
                        $activityDate = $activity->created_at->isToday()
                            ? 'Сегодня, ' . $activity->created_at->format('H:i')
                            : $activity->created_at->format('d.m.Y H:i');
                        $activityTopic = $activity->description ?: ($activity->type ?: 'Действие');
                    @endphp

                    <article class="kgd-mobile-card">
                        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:0.5rem;">
                            <div style="min-width:0;">
                                <div style="font-size:0.7rem; color:#9ca3af; text-transform:uppercase; letter-spacing:0.06em;">Родитель</div>
                                <div style="font-weight:700; overflow-wrap:anywhere;">{{ $parentName }}</div>
                            </div>
                            <span class="kgd-status" style="background-color: {{ $statusConf['color'] }}20; color: {{ $statusConf['color'] }};">{{ $statusConf['label'] }}</span>
                        </div>
                        <div style="margin-top:0.55rem; font-size:0.9rem; color:#6b7280; overflow-wrap:anywhere;">Ребенок: {{ $childName }}</div>
                        <div style="margin-top:0.35rem; font-size:0.9rem; color:#6b7280; overflow-wrap:anywhere;">Тема: {{ $activityTopic }}</div>
                        <div style="margin-top:0.35rem; font-size:0.85rem; color:#9ca3af;">Дата: {{ $activityDate }}</div>
                    </article>
                @empty
                    <div style="padding:1rem 0; text-align:center; color:#9ca3af;">Пока нет последних коммуникаций.</div>
                @endforelse
            </div>

            <div class="kgd-comm-table-wrap">
                <table class="kgd-comm-table">
                    <thead>
                        <tr>
                            <th style="padding-left:0.1rem;">Родитель</th>
                            <th>Ребенок</th>
                            <th>Тема</th>
                            <th>Дата</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->recentActivities as $activity)
                            @php
                                $lead = $activity->lead;
                                $statusConf = $this->statuses[$lead?->status] ?? ['label' => $lead?->status ?? 'Без статуса', 'color' => '#6b7280'];
                                $parentName = $lead?->parent_name ?? 'Неизвестно';
                                $initials = collect(explode(' ', $parentName))
                                    ->filter()
                                    ->map(fn($s) => mb_substr($s, 0, 1))
                                    ->take(2)
                                    ->join('');
                                $childFromRelation = trim(($lead?->child?->first_name ?? '') . ' ' . ($lead?->child?->last_name ?? ''));
                                $childName = $lead?->child_name ?: ($childFromRelation ?: '—');
                                $activityDate = $activity->created_at->isToday()
                                    ? 'Сегодня, ' . $activity->created_at->format('H:i')
                                    : $activity->created_at->format('d.m.Y H:i');
                                $activityTopic = $activity->description ?: ($activity->type ?: 'Действие');
                            @endphp

                            <tr>
                                <td style="padding-left:0.1rem;">
                                    <div class="kgd-parent">
                                        <span class="kgd-avatar">{{ $initials !== '' ? $initials : '??' }}</span>
                                        <span style="font-weight: 700; overflow-wrap:anywhere;">{{ $parentName }}</span>
                                    </div>
                                </td>
                                <td style="color:#6b7280;">{{ $childName }}</td>
                                <td style="color:#6b7280;">{{ $activityTopic }}</td>
                                <td style="white-space: nowrap; color:#9ca3af;">{{ $activityDate }}</td>
                                <td>
                                    <span class="kgd-status" style="background-color: {{ $statusConf['color'] }}20; color: {{ $statusConf['color'] }};">{{ $statusConf['label'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:1rem 0; text-align:center; color:#9ca3af;">Пока нет последних коммуникаций.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-filament-panels::page>
