<?php

namespace ClarkWinkelmann\PopularDiscussionBadge;

use Flarum\Api\Resource;
use Flarum\Api\Schema;
use Flarum\Discussion\Discussion;
use Flarum\Extend;
use Flarum\Settings\SettingsRepositoryInterface;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__ . '/js/dist/forum.js')
        ->css(__DIR__ . '/resources/less/forum.less'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__ . '/js/dist/admin.js')
        ->css(__DIR__ . '/resources/less/admin.less'),

    new Extend\Locales(__DIR__ . '/resources/locale'),

    (new Extend\Console())
        ->command(Console\UpdatePopularDiscussions::class),

    (new Extend\Conditional())
        ->whenSetting('clarkwinkelmann-popular-discussion-badge.mode', 'scheduler', fn () => [
            (new Extend\Console())
                ->schedule(Console\UpdatePopularDiscussions::class, Console\UpdateSchedule::class),
        ]),

    (new Extend\ApiResource(Resource\DiscussionResource::class))
        ->fields(fn() => [
            Schema\Boolean::make('isPopular')
                ->get(fn(Discussion $discussion) => $discussion->is_popular),
        ]),

    (new Extend\ApiResource(Resource\ForumResource::class))
        ->fields(fn() => [
            Schema\Arr::make('popularDiscussionBadgeConditions')
                ->visible(function () {
                    $settings = resolve(SettingsRepositoryInterface::class);

                    // Only include the conditions if we are in Frontend mode
                    // The presence of the conditions will signal the frontend to use Frontend mode
                    return $settings->get('clarkwinkelmann-popular-discussion-badge.mode') !== 'scheduler';
                })
                ->get(function () {
                    $settings = resolve(SettingsRepositoryInterface::class);

                    $conditions = json_decode((string)$settings->get('clarkwinkelmann-popular-discussion-badge.conditions'));

                    if (is_array($conditions)) {
                        return $conditions;
                    }

                    return [];
                }),
        ]),
];
