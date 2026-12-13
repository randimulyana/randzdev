@include('errors.layout', [
    'code' => '500',
    'title' => __('Server Error'),
    'heading' => __('Something Went Wrong'),
    'description' => __('An unexpected internal error occurred while processing your request. Please try again shortly.'),
    'badgeClass' => 'bg-red-50 dark:bg-red-950/50 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-900/50',
])
