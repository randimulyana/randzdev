@include('errors.layout', [
    'code' => '403',
    'title' => __('Forbidden'),
    'heading' => __('Access Denied'),
    'description' => __('You do not have permission to access this resource or perform this action.'),
    'badgeClass' => 'bg-red-50 dark:bg-red-950/50 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-900/50',
])
