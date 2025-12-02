<?php

namespace App\Filament\Resources\VisitorSessions\Schemas;

use App\Filament\Resources\VisitorSessions\VisitorSessionResource;
use App\Models\VisitorPageView;
use App\Models\VisitorSession;
use App\Models\VisitorSessionLink;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;

class VisitorSessionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Session'))
                ->schema([
                    TextEntry::make('id')->label('ID')->copyable(),
                    TextEntry::make('ip_address')->label('IP')->placeholder('-'),
                    TextEntry::make('user_agent')->label('User agent')->placeholder('-')->columnSpanFull(),
                    TextEntry::make('first_seen_at')->label('First seen')->dateTime()->placeholder('-'),
                    TextEntry::make('last_seen_at')->label('Last seen')->dateTime()->placeholder('-'),
                    TextEntry::make('duration')
                        ->label('Duration')
                        ->state(fn (VisitorSession $record) => self::durationFor($record))
                        ->badge()
                        ->color('gray'),
                ])
                ->columns(2),

            Section::make(__('Linked Sessions'))
                ->description(__('Sessions we think are related to this one.'))
                ->schema([
                    // “no data” message:
                    TextEntry::make('no_links_msg')
                        ->state(__('No linked sessions.'))
                        ->visible(fn (VisitorSession $record) => empty(self::linkedSessionsState($record)))
                        ->color('gray'),

                    RepeatableEntry::make('linkedSessions')
                        ->state(fn (VisitorSession $record) => self::linkedSessionsState($record))
                        ->schema([
                            TextEntry::make('link_id')->label('Link ID')->copyable(),
                            TextEntry::make('other_session_id')
                                ->label('Session ID')
                                ->url(fn ($state) => VisitorSessionResource::getUrl('view', ['record' => $state]), shouldOpenInNewTab: true)
                                ->copyable(),
                            TextEntry::make('reason')->label('Reason'),
                            TextEntry::make('confidence')->label('Confidence')->badge()->color('info'),
                            TextEntry::make('created_at')->label('Linked at')->dateTime(),
                        ])
                        ->columns(5),
                ])
                ->collapsed()
                ->collapsible(),

            Section::make(__('Page Views in this Session'))
                ->schema([
                    // “no data” message:
                    TextEntry::make('no_views_msg')
                        ->state(__('No page views recorded for this session.'))
                        ->visible(fn (VisitorSession $record) => empty(self::pageViewsState($record)))
                        ->color('gray'),

                    RepeatableEntry::make('pageViews')
                        ->state(fn (VisitorSession $record) => self::pageViewsState($record))
                        ->schema([
                            TextEntry::make('viewed_at')->label('Viewed at')->dateTime(),
                            TextEntry::make('path')->label('Path')->copyable(),
                            TextEntry::make('referrer')->label('Referrer')->placeholder('-'),
                            TextEntry::make('duration')->label('Duration')->badge()->color('gray'),
                        ])
                        ->columns(4),
                ]),
        ]);
    }

    private static function durationFor(VisitorSession $record): string
    {
        $first = $record->first_seen_at ? Carbon::parse($record->first_seen_at) : null;
        $last = $record->last_seen_at ? Carbon::parse($record->last_seen_at) : null;

        if (! $first || ! $last) {
            return '—';
        }

        $secs = $first->diffInSeconds($last); // absolute

        return self::humanSeconds($secs);
    }

    private static function linkedSessionsState(VisitorSession $record): array
    {
        $links = VisitorSessionLink::query()
            ->where('source_session_id', $record->id)
            ->orWhere('target_session_id', $record->id)
            ->orderByDesc('created_at')
            ->get();

        return $links->map(function (VisitorSessionLink $link) use ($record) {
            $otherId = $link->source_session_id === $record->id
                ? $link->target_session_id
                : $link->source_session_id;

            return [
                'link_id' => (string) $link->id,
                'other_session_id' => (string) $otherId,
                'reason' => $link->reason,
                'confidence' => (string) $link->confidence,
                'created_at' => $link->created_at,
            ];
        })->all();
    }

    private static function pageViewsState(VisitorSession $record): array
    {
        $views = VisitorPageView::query()
            ->where('visitor_session_id', $record->id)
            ->orderBy('viewed_at')
            ->get();

        if ($views->isEmpty()) {
            return [];
        }

        $lastSeen = $record->last_seen_at ? Carbon::parse($record->last_seen_at) : null;

        $rows = [];
        foreach ($views as $i => $view) {
            $start = $view->viewed_at ? Carbon::parse($view->viewed_at) : null;

            $nextStart = null;
            if (isset($views[$i + 1])) {
                $nextStart = $views[$i + 1]->viewed_at ? Carbon::parse($views[$i + 1]->viewed_at) : null;
            } elseif ($lastSeen) {
                $nextStart = $lastSeen;
            }

            $duration = '—';
            if ($start && $nextStart) {
                $secs = $start->diffInSeconds($nextStart); // absolute
                $duration = self::humanSeconds($secs);
            }

            $rows[] = [
                'viewed_at' => $view->viewed_at,
                'path' => $view->path ?: '/',
                'referrer' => $view->referrer,
                'duration' => $duration,
            ];
        }

        return $rows;
    }

    private static function humanSeconds(int $seconds): string
    {
        $seconds = max(0, $seconds);

        if ($seconds < 60) {
            return "{$seconds}s";
        }

        $minutes = intdiv($seconds, 60);
        $rem = $seconds % 60;

        if ($minutes < 60) {
            return $rem ? "{$minutes}m {$rem}s" : "{$minutes}m";
        }

        $hours = intdiv($minutes, 60);
        $minRem = $minutes % 60;

        return $minRem ? "{$hours}h {$minRem}m" : "{$hours}h";
    }
}
