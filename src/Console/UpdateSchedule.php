<?php

namespace ClarkWinkelmann\PopularDiscussionBadge\Console;

use Flarum\Settings\SettingsRepositoryInterface;
use Illuminate\Console\Scheduling\Event;

class UpdateSchedule
{
    public function __construct(public SettingsRepositoryInterface $settings)
    {
    }

    public function __invoke(Event $event): void
    {
        $frequency = $this->settings->get('clarkwinkelmann-popular-discussion-badge.scheduler_frequency', 'hourly');

        switch ($frequency) {
            case 'everyFiveMinutes':
                $event->everyFiveMinutes();
                break;
            case 'everyTenMinutes':
                $event->everyTenMinutes();
                break;
            case 'everyFifteenMinutes':
                $event->everyFifteenMinutes();
                break;
            case 'everyThirtyMinutes':
                $event->everyThirtyMinutes();
                break;
            case 'hourly':
            default:
                $event->hourly();
                break;
        }

        $event->withoutOverlapping();
    }
}
