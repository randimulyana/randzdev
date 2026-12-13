@include('errors.layout', [
    'code' => '404',
    'title' => __('Not Found'),
    'heading' => __('Page Not Found'),
    'description' => __('The page, article, project, or lesson you are looking for could not be found or has been moved.'),
    'badgeClass' => 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-100 dark:border-indigo-900/50',
])
