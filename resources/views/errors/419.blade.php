@include('errors.layout', [
    'code' => '419',
    'title' => __('Page Expired'),
    'heading' => __('Session Expired'),
    'description' => __('Your form session has expired for security reasons. Please refresh the page and try submitting again.'),
    'badgeClass' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-900/50',
])
