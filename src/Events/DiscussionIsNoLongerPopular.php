<?php

namespace ClarkWinkelmann\PopularDiscussionBadge\Events;

/**
 * This event will only be dispatched if the extension is using the scheduler mode.
 */
class DiscussionIsNoLongerPopular
{
    public function __construct(
        public int $discussionId
    )
    {
    }
}
