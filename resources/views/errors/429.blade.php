@include('errors.layout', [
    'code' => '429',
    'title' => __('Too Many Requests'),
    'heading' => __('Slow Down a Moment'),
    'description' => __('You have sent too many requests in a short period. Please wait a moment before trying again.'),
    'badgeClass' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-900/50',
])
